<?php

namespace App\Actions;

use App\Enums\LeadStatus;
use App\Jobs\DeliverLeadWebhook;
use App\Models\Form;
use App\Models\Lead;
use App\Models\Page;
use App\Models\PageVariant;
use App\Notifications\LeadReceived;
use App\PageBuilder\BlockData;
use App\PageBuilder\FormRules;
use App\PageBuilder\FormSchema;
use App\PageBuilder\PageStats;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * A visitor submits a form. The server always re-checks everything:
 * honeypot, field types, consent, duplicates and the form rules. Blocked
 * submissions are kept with their reason and never integrated; the others
 * count as conversions and go to the webhook unless a rule says otherwise.
 *
 * @phpstan-type Result array{status: string, message: string|null, redirect: string|null, lead: Lead|null}
 */
class SubmitLead
{
    /**
     * Name of the honeypot input (must stay empty).
     */
    public const string HONEYPOT = '_website';

    /**
     * @param  array<string, mixed>  $input  raw request input
     * @param  array{page: ?Page, variant: ?PageVariant, utm: array<string, string>, ip: ?string, user_agent: ?string}  $context
     * @return array{status: string, message: string|null, redirect: string|null, lead: Lead|null}
     */
    public function handle(Form $form, array $input, array $context): array
    {
        $settings = $form->resolvedSettings();
        $utm = $context['utm'];

        if ($settings['honeypot'] && filled($input[self::HONEYPOT] ?? null)) {
            return ['status' => 'accepted', 'message' => $this->successMessage($settings), 'redirect' => null, 'lead' => null];
        }

        $fields = $form->fieldList();
        $raw = [];

        foreach ($fields as $field) {
            $raw[$field['key']] = FormSchema::isVisible($field)
                ? ($input[$field['key']] ?? null)
                : $this->hiddenValue($field, $utm);
        }

        $preview = FormRules::evaluate($form->rules ?? [], $raw, $utm);
        $values = $this->validated($fields, $raw, $input, $preview, $settings);
        $outcome = FormRules::evaluate($form->rules ?? [], $values, $utm);

        $status = match (true) {
            $outcome['blocked'] => LeadStatus::Blocked,
            $outcome['skip_integrations'] => LeadStatus::AcceptedWithoutIntegrations,
            default => LeadStatus::Accepted,
        };
        $reason = $outcome['blocked'] ? ($outcome['message'] ?? __('forms.public.blocked')) : null;

        if (! $outcome['blocked'] && $settings['block_duplicates'] && $this->isDuplicate($form, $values)) {
            $status = LeadStatus::Blocked;
            $reason = __('forms.public.duplicate');
        }

        $lead = new Lead([
            'site_id' => $form->site_id,
            'form_id' => $form->id,
            'page_id' => $context['page']?->id,
            'page_variant_id' => $context['variant']?->id,
            'data' => $values,
            'status' => $status,
            'blocked_rule' => $status === LeadStatus::Blocked ? $outcome['rule'] : null,
            'block_reason' => $reason !== null ? mb_substr($reason, 0, 500) : null,
            'tags' => $outcome['tags'],
            'utm' => $utm,
            'ip_hash' => $context['ip'] !== null ? hash_hmac('sha256', $context['ip'], (string) config('app.key')) : null,
            'user_agent' => $context['user_agent'] !== null ? mb_substr($context['user_agent'], 0, 255) : null,
        ]);
        $lead->account_id = $form->account_id;
        $lead->save();

        if ($status === LeadStatus::Blocked) {
            return ['status' => 'blocked', 'message' => $reason, 'redirect' => null, 'lead' => $lead];
        }

        if ($context['variant'] !== null) {
            PageStats::recordConversion($context['variant']->id);
        }

        if ($status === LeadStatus::Accepted && filled($settings['webhook_url'])) {
            DeliverLeadWebhook::dispatch($lead->id, $lead->account_id);
        }

        Notification::send(
            $form->site->account->users()->where('is_active', true)->get(),
            new LeadReceived($lead->id, $form->name, $lead->displayName() ?? $lead->email() ?? '#'.$lead->id),
        );

        return [
            'status' => 'accepted',
            'message' => $this->successMessage($settings),
            'redirect' => $this->redirect($form, $outcome['redirect'], $settings, $utm),
            'lead' => $lead,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $fields
     * @param  array<string, mixed>  $raw
     * @param  array<string, mixed>  $input
     * @param  array<string, mixed>  $preview
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    private function validated(array $fields, array $raw, array $input, array $preview, array $settings): array
    {
        $rules = [];
        $attributes = [];
        $data = $raw;

        foreach ($fields as $field) {
            $key = $field['key'];

            if (! FormSchema::isVisible($field) || in_array($key, $preview['hidden'], true)) {
                continue;
            }

            $required = $field['required'] || in_array($key, $preview['required'], true);
            $attributes[$key] = $field['label'];
            $rules[$key] = match ($field['type']) {
                'email' => [$required ? 'required' : 'nullable', 'string', 'email', 'max:255'],
                'phone' => [$required ? 'required' : 'nullable', 'string', 'regex:/^[0-9+().\-\s]{8,20}$/'],
                'number' => [$required ? 'required' : 'nullable', 'numeric'],
                'date' => [$required ? 'required' : 'nullable', 'date'],
                'textarea' => [$required ? 'required' : 'nullable', 'string', 'max:2000'],
                'select' => [$required ? 'required' : 'nullable', Rule::in($field['options'])],
                'multiselect' => [$required ? 'required' : 'nullable', 'array'],
                'checkbox' => [$required ? 'accepted' : 'nullable', 'boolean'],
                default => [$required ? 'required' : 'nullable', 'string', 'max:255'],
            };

            if ($field['type'] === 'multiselect') {
                $rules[$key.'.*'] = [Rule::in($field['options'])];
            }
        }

        if ($settings['consent_required']) {
            $data['_consent'] = $input['_consent'] ?? null;
            $rules['_consent'] = ['accepted'];
            $attributes['_consent'] = __('forms.public.consent_attribute');
        }

        Validator::make($data, $rules, [], $attributes)->validate();

        $values = [];

        foreach ($fields as $field) {
            $key = $field['key'];

            if (in_array($key, $preview['hidden'], true)) {
                continue;
            }

            $value = $raw[$key] ?? null;
            $values[$key] = match ($field['type']) {
                'checkbox' => (bool) $value,
                'multiselect' => array_values((array) $value),
                default => $value === null ? null : mb_substr(trim((string) $value), 0, 2000),
            };
        }

        return $values;
    }

    /**
     * @param  array<string, mixed>  $field
     * @param  array<string, string>  $utm
     */
    private function hiddenValue(array $field, array $utm): ?string
    {
        $value = (string) ($field['value'] ?? '');

        return in_array($value, FormSchema::UTM_PARAMETERS, true) ? ($utm[$value] ?? null) : $value;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function isDuplicate(Form $form, array $values): bool
    {
        $emails = array_filter($values, fn (mixed $value): bool => is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false);

        if ($emails === []) {
            return false;
        }

        $key = array_key_first($emails);

        return Lead::withoutGlobalScope(Lead::ACCOUNT_SCOPE)
            ->where('form_id', $form->id)
            ->where('status', '!=', LeadStatus::Blocked)
            ->where('created_at', '>=', now()->subDay())
            ->where("data->{$key}", $emails[$key])
            ->exists();
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private function successMessage(array $settings): string
    {
        return $settings['success_message'] ?? __('forms.public.success');
    }

    /**
     * @param  array<string, mixed>  $settings
     * @param  array<string, string>  $utm
     */
    private function redirect(Form $form, ?string $ruleRedirect, array $settings, array $utm): ?string
    {
        $url = $ruleRedirect;

        if ($url === null && $settings['success_mode'] === 'redirect') {
            $url = $settings['redirect_page_id'] !== null
                ? Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)->where('site_id', $form->site_id)->find($settings['redirect_page_id'])?->publicPath()
                : $settings['redirect_url'];
        }

        if ($url === null || ! BlockData::isSafeUrl($url)) {
            return null;
        }

        if ($settings['pass_utms'] && $utm !== []) {
            $url .= (str_contains($url, '?') ? '&' : '?').http_build_query($utm);
        }

        return $url;
    }
}
