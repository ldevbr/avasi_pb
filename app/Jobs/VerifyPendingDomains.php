<?php

namespace App\Jobs;

use App\Enums\DomainKind;
use App\Enums\DomainStatus;
use App\Models\Domain;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Scheduled every five minutes: queues a DNS check for every custom domain
 * that is not working yet (pending or failing), across all accounts.
 */
class VerifyPendingDomains implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(): void
    {
        Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)
            ->where('kind', DomainKind::Custom)
            ->whereIn('status', [DomainStatus::Pending, DomainStatus::Failing])
            ->select(['id', 'account_id'])
            ->lazyById()
            ->each(fn (Domain $domain) => VerifyDomainDns::dispatch($domain->id, $domain->account_id));
    }
}
