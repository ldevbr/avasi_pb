<?php

namespace App\Actions;

use App\Enums\LeadStatus;
use App\Jobs\DeliverLeadWebhook;
use App\Models\Lead;

/**
 * Sends a lead to its form's webhook again. Blocked leads are never sent.
 * Returns whether a delivery was queued.
 */
class ResendLeadIntegration
{
    public function handle(Lead $lead): bool
    {
        if ($lead->status === LeadStatus::Blocked || blank($lead->form?->resolvedSettings()['webhook_url'])) {
            return false;
        }

        DeliverLeadWebhook::dispatch($lead->id, $lead->account_id);

        return true;
    }
}
