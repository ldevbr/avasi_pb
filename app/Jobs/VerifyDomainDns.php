<?php

namespace App\Jobs;

use App\Actions\VerifyDomain;
use App\Models\Account;
use App\Models\Domain;
use App\Support\CurrentAccount;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Checks the DNS of one custom domain. Runs in the domain's account, never
 * the logged-in user's: it receives the account id and sets it.
 */
class VerifyDomainDns implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120];

    public function __construct(
        public readonly int $domainId,
        public readonly int $accountId,
    ) {}

    public function uniqueId(): string
    {
        return (string) $this->domainId;
    }

    public function handle(CurrentAccount $currentAccount, VerifyDomain $verifyDomain): void
    {
        $account = Account::find($this->accountId);

        if ($account === null) {
            return;
        }

        $currentAccount->set($account);

        $domain = Domain::query()->find($this->domainId);

        if ($domain !== null) {
            $verifyDomain->handle($domain);
        }
    }
}
