<?php

namespace App\Actions;

use App\Enums\LeadStatus;
use App\Jobs\DeliverLeadWebhook;
use App\Models\Lead;
use App\PageBuilder\PageStats;

/**
 * "Aceitar mesmo assim": a blocked lead becomes accepted, counts as a
 * conversion and goes to the integrations.
 */
class AcceptLead
{
    public function handle(Lead $lead): Lead
    {
        if ($lead->status !== LeadStatus::Blocked) {
            return $lead;
        }

        $lead->update(['status' => LeadStatus::Accepted]);

        if ($lead->page_variant_id !== null) {
            PageStats::recordConversion($lead->page_variant_id);
        }

        if (filled($lead->form?->resolvedSettings()['webhook_url'])) {
            DeliverLeadWebhook::dispatch($lead->id, $lead->account_id);
        }

        return $lead;
    }
}
