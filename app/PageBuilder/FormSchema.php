<?php

namespace App\PageBuilder;

use App\Models\Site;
use App\Support\WebhookUrl;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Shapes of a form, kept as JSON on `forms`:
 *
 * - field: id, key, type, label, placeholder, required, options (list), value
 *   (hidden fields: `utm_source`... or a fixed value);
 * - rule: id, enabled, match (all|any), conditions [{source, operator, value}],
 *   actions [{type, value}]; a source is `field:{key}` or `utm:{name}`;
 * - settings: see defaultSettings().
 *
 * `normalize()` turns the editor state into these shapes and validates them.
 */
final class FormSchema
{
    /**
     * @var list<string>
     */
    public const array FIELD_TYPES = ['text', 'email', 'phone', 'number', 'textarea', 'select', 'multiselect', 'checkbox', 'date', 'hidden'];

    /**
     * @var list<string>
     */
    public const array OPERATORS = ['equals', 'not_equals', 'contains', 'not_contains', 'starts_with', 'not_starts_with', 'empty', 'not_empty'];

    /**
     * @var list<string>
     */
    public const array ACTIONS = ['block', 'skip_integrations', 'add_tag', 'redirect', 'hide_field', 'require_field'];

    /**
     * @var list<string>
     */
    public const array UTM_PARAMETERS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'success_mode' => 'message',
            'success_message' => null,
            'redirect_page_id' => null,
            'redirect_url' => null,
            'pass_utms' => true,
            'webhook_url' => null,
            'honeypot' => true,
            'block_duplicates' => false,
            'consent_required' => false,
            'consent_text' => null,
        ];
    }

    /**
     * Name and e-mail, the usual start of a capture form.
     *
     * @return list<array<string, mixed>>
     */
    public static function starterFields(): array
    {
        return [
            ['id' => (string) Str::uuid(), 'key' => 'nome', 'type' => 'text', 'label' => __('forms.starter.name'), 'placeholder' => null, 'required' => true, 'options' => [], 'value' => null],
            ['id' => (string) Str::uuid(), 'key' => 'email', 'type' => 'email', 'label' => __('forms.starter.email'), 'placeholder' => null, 'required' => true, 'options' => [], 'value' => null],
        ];
    }

    /**
     * Field types that collect a value from the visitor (hidden ones come
     * from the URL or a fixed value).
     */
    public static function isVisible(array $field): bool
    {
        return ($field['type'] ?? null) !== 'hidden';
    }

    /**
     * Validated fields, rules and settings from the editor state.
     *
     * @param  array<string, mixed>  $state
     * @return array{fields: list<array<string, mixed>>, rules: list<array<string, mixed>>, settings: array<string, mixed>}
     */
    public static function normalize(array $state, Site $site): array
    {
        $fields = [];
        $keys = [];

        foreach (array_values((array) ($state['fields'] ?? [])) as $index => $field) {
            $label = trim((string) ($field['label'] ?? ''));
            $type = in_array($field['type'] ?? null, self::FIELD_TYPES, true) ? $field['type'] : 'text';
            $key = Str::slug((string) (($field['key'] ?? '') !== '' ? $field['key'] : $label), '_');
            $options = array_values(array_filter(array_map(fn (mixed $option): string => trim((string) $option), (array) ($field['options'] ?? []))));

            self::assert($label !== '' && mb_strlen($label) <= 120, "fields.{$index}.label", 'forms.validation.field_label');
            self::assert($key !== '' && mb_strlen($key) <= 40 && ! in_array($key, $keys, true), "fields.{$index}.key", 'forms.validation.field_key');
            self::assert(! in_array($type, ['select', 'multiselect'], true) || $options !== [], "fields.{$index}.options", 'forms.validation.field_options');

            $keys[] = $key;
            $fields[] = [
                'id' => is_string($field['id'] ?? null) && $field['id'] !== '' ? $field['id'] : (string) Str::uuid(),
                'key' => $key,
                'type' => $type,
                'label' => $label,
                'placeholder' => filled($field['placeholder'] ?? null) ? mb_substr(trim((string) $field['placeholder']), 0, 120) : null,
                'required' => $type !== 'hidden' && (bool) ($field['required'] ?? false),
                'options' => array_slice($options, 0, 30),
                'value' => $type === 'hidden' ? mb_substr(trim((string) ($field['value'] ?? '')), 0, 120) : null,
            ];
        }

        self::assert($fields !== [], 'fields', 'forms.validation.no_fields');

        $sources = [...array_map(fn (string $key): string => 'field:'.$key, $keys), ...array_map(fn (string $utm): string => 'utm:'.$utm, self::UTM_PARAMETERS)];
        $rules = [];

        foreach (array_values((array) ($state['rules'] ?? [])) as $index => $rule) {
            $conditions = [];

            foreach (array_values((array) ($rule['conditions'] ?? [])) as $conditionIndex => $condition) {
                $path = "rules.{$index}.conditions.{$conditionIndex}";
                self::assert(in_array($condition['source'] ?? null, $sources, true), "{$path}.source", 'forms.validation.rule_source');
                self::assert(in_array($condition['operator'] ?? null, self::OPERATORS, true), "{$path}.operator", 'forms.validation.rule_operator');

                $conditions[] = [
                    'source' => $condition['source'],
                    'operator' => $condition['operator'],
                    'value' => mb_substr(trim((string) ($condition['value'] ?? '')), 0, 255),
                ];
            }

            $actions = [];

            foreach (array_values((array) ($rule['actions'] ?? [])) as $actionIndex => $action) {
                $path = "rules.{$index}.actions.{$actionIndex}";
                $type = $action['type'] ?? null;
                $value = trim((string) ($action['value'] ?? ''));

                self::assert(in_array($type, self::ACTIONS, true), "{$path}.type", 'forms.validation.rule_action');
                self::assert(! in_array($type, ['hide_field', 'require_field'], true) || in_array($value, $keys, true), "{$path}.value", 'forms.validation.rule_field');
                self::assert($type !== 'redirect' || BlockData::isSafeUrl($value), "{$path}.value", 'forms.validation.rule_redirect');
                self::assert($type !== 'add_tag' || ($value !== '' && mb_strlen($value) <= 40), "{$path}.value", 'forms.validation.rule_tag');

                $actions[] = ['type' => $type, 'value' => in_array($type, ['skip_integrations'], true) ? null : mb_substr($value, 0, 500)];
            }

            self::assert($conditions !== [], "rules.{$index}.conditions", 'forms.validation.rule_empty');
            self::assert($actions !== [], "rules.{$index}.actions", 'forms.validation.rule_empty');

            $rules[] = [
                'id' => is_string($rule['id'] ?? null) && $rule['id'] !== '' ? $rule['id'] : (string) Str::uuid(),
                'enabled' => (bool) ($rule['enabled'] ?? true),
                'match' => ($rule['match'] ?? 'all') === 'any' ? 'any' : 'all',
                'conditions' => $conditions,
                'actions' => $actions,
            ];
        }

        $given = (array) ($state['settings'] ?? []);
        $settings = array_intersect_key(array_replace(self::defaultSettings(), $given), self::defaultSettings());

        $settings['success_mode'] = $settings['success_mode'] === 'redirect' ? 'redirect' : 'message';
        $settings['redirect_page_id'] = is_numeric($settings['redirect_page_id']) && $site->pages()->whereKey($settings['redirect_page_id'])->exists() ? (int) $settings['redirect_page_id'] : null;
        $settings['redirect_url'] = filled($settings['redirect_url']) ? trim((string) $settings['redirect_url']) : null;
        $settings['webhook_url'] = filled($settings['webhook_url']) ? trim((string) $settings['webhook_url']) : null;

        foreach (['pass_utms', 'honeypot', 'block_duplicates', 'consent_required'] as $flag) {
            $settings[$flag] = (bool) $settings[$flag];
        }

        foreach (['success_message' => 500, 'consent_text' => 500] as $text => $max) {
            $settings[$text] = filled($settings[$text]) ? mb_substr(trim((string) $settings[$text]), 0, $max) : null;
        }

        self::assert($settings['redirect_url'] === null || BlockData::isSafeUrl($settings['redirect_url']), 'settings.redirect_url', 'forms.validation.redirect');
        self::assert($settings['success_mode'] === 'message' || $settings['redirect_page_id'] !== null || $settings['redirect_url'] !== null, 'settings.redirect_url', 'forms.validation.redirect');
        self::assert($settings['webhook_url'] === null || WebhookUrl::isWellFormed($settings['webhook_url']), 'settings.webhook_url', 'forms.validation.webhook');

        return ['fields' => $fields, 'rules' => $rules, 'settings' => $settings];
    }

    private static function assert(bool $condition, string $key, string $message): void
    {
        if (! $condition) {
            throw ValidationException::withMessages([$key => __($message)]);
        }
    }
}
