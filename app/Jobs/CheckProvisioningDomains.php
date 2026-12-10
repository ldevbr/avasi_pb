<?php

namespace App\Jobs;

use App\Actions\CheckDomainCertificate;
use App\Enums\DomainKind;
use App\Enums\DomainStatus;
use App\Models\Account;
use App\Models\Domain;
use App\Support\CurrentAccount;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Scheduled every ten minutes: custom domains verified more than
 * `CheckDomainCertificate::GRACE_MINUTES` ago and still waiting for their
 * certificate are checked over HTTPS, each in its own account.
 */
class CheckProvisioningDomains implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct()
    {
        $this->onQueue('domains');
    }

    public function handle(CurrentAccount $currentAccount, CheckDomainCertificate $check): void
    {
        Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)
            ->where('kind', DomainKind::Custom)
            ->where('status', DomainStatus::Verified)
            ->where('last_checked_at', '<=', now()->subMinutes(CheckDomainCertificate::GRACE_MINUTES))
            ->lazyById()
            ->each(function (Domain $domain) use ($currentAccount, $check): void {
                $account = Account::find($domain->account_id);

                if ($account === null) {
                    return;
                }

                $currentAccount->set($account);
                $check->handle($domain);
            });

        $currentAccount->clear();
    }
}
