<?php

namespace App\Jobs;

use App\Contracts\DnsResolver;
use App\Enums\LeadStatus;
use App\Models\Account;
use App\Models\Lead;
use App\Models\LeadDelivery;
use App\Notifications\LeadIntegrationFailed;
use App\Support\CurrentAccount;
use App\Support\WebhookUrl;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Throwable;

/**
 * Posts a lead as JSON to its form's webhook, recording every attempt.
 * Retries with backoff; when it keeps failing the lead becomes
 * "integration failed" and the account owners are notified. Runs in the
 * lead's account.
 */
class DeliverLeadWebhook implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300];

    public function __construct(
        public readonly int $leadId,
        public readonly int $accountId,
    ) {}

    public function handle(CurrentAccount $currentAccount, DnsResolver $dns): void
    {
        $account = Account::find($this->accountId);

        if ($account === null) {
            return;
        }

        $currentAccount->set($account);
        $lead = Lead::query()->with(['form', 'page', 'variant', 'site'])->find($this->leadId);
        $url = $lead?->form?->resolvedSettings()['webhook_url'];

        if ($lead === null || blank($url)) {
            return;
        }

        if (! WebhookUrl::isAllowed($url, $dns)) {
            $this->record($lead, $url, null, __('leads.deliveries.not_allowed'));
            $this->markFailed($lead);

            return;
        }

        try {
            $response = Http::timeout(10)->acceptJson()->withoutRedirecting()->post($url, self::payload($lead));
        } catch (Throwable $exception) {
            $this->record($lead, $url, null, mb_substr($exception->getMessage(), 0, 500));

            throw new RuntimeException('Webhook unreachable.', previous: $exception);
        }

        $this->record($lead, $url, $response->status(), $response->successful() ? null : mb_substr($response->body(), 0, 500));

        if (! $response->successful()) {
            throw new RuntimeException("Webhook answered {$response->status()}.");
        }

        if ($lead->status === LeadStatus::IntegrationFailed) {
            $lead->update(['status' => LeadStatus::Accepted]);
        }
    }

    public function failed(?Throwable $exception): void
    {
        app(CurrentAccount::class)->set(Account::findOrFail($this->accountId));
        $lead = Lead::query()->find($this->leadId);

        if ($lead !== null) {
            $this->markFailed($lead);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function payload(Lead $lead): array
    {
        return [
            'event' => 'lead.created',
            'lead_id' => $lead->id,
            'site' => $lead->site?->name,
            'form' => $lead->form?->name,
            'page' => $lead->page?->publicPath(),
            'variant' => $lead->variant?->key,
            'data' => $lead->data,
            'tags' => $lead->tags,
            'utm' => $lead->utm,
            'created_at' => $lead->created_at?->toIso8601String(),
        ];
    }

    private function record(Lead $lead, string $url, ?int $status, ?string $error): void
    {
        $delivery = new LeadDelivery(['lead_id' => $lead->id, 'url' => $url, 'status_code' => $status, 'success' => $error === null, 'error' => $error]);
        $delivery->account_id = $lead->account_id;
        $delivery->save();
    }

    private function markFailed(Lead $lead): void
    {
        if ($lead->status === LeadStatus::IntegrationFailed) {
            return;
        }

        $lead->update(['status' => LeadStatus::IntegrationFailed]);

        Notification::send(
            $lead->site->account->users()->where('is_active', true)->get(),
            new LeadIntegrationFailed($lead->id, (string) $lead->form?->name, $lead->displayName() ?? $lead->email() ?? '#'.$lead->id),
        );
    }
}
