<?php

namespace App\Jobs;

use App\Enums\DomainKind;
use App\Enums\DomainStatus;
use App\Models\Account;
use App\Models\Domain;
use App\Services\PloiClient;
use App\Support\CurrentAccount;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\URL;
use Throwable;

/**
 * Makes sure the domain is a tenant on Ploi (creating it only when the
 * listing does not have it) and asks for its certificate with a signed
 * webhook. The domain stays "verified" until the webhook arrives. Errors
 * are recorded in `last_error` and the job retries with backoff.
 */
class ProvisionPloiTenant implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, Queueable;

    public const string ERROR_TENANT = 'ploi_tenant_failed';

    public const string ERROR_CERTIFICATE = 'ploi_certificate_failed';

    /**
     * How long the webhook URL given to Ploi stays valid.
     */
    public const int WEBHOOK_VALID_HOURS = 24;

    public int $tries = 5;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300, 900, 1800];

    public function __construct(
        public readonly int $domainId,
        public readonly int $accountId,
    ) {
        $this->onQueue('domains');
    }

    public function uniqueId(): string
    {
        return (string) $this->domainId;
    }

    public function handle(CurrentAccount $currentAccount, PloiClient $ploi): void
    {
        $account = Account::find($this->accountId);

        if ($account === null) {
            return;
        }

        $currentAccount->set($account);
        $domain = Domain::query()->find($this->domainId);

        if ($domain === null || $domain->kind !== DomainKind::Custom || $domain->status !== DomainStatus::Verified) {
            return;
        }

        $this->step($domain, self::ERROR_TENANT, function () use ($ploi, $domain): void {
            if (! in_array($domain->hostname, $ploi->listTenants(), true)) {
                $ploi->createTenant($domain->hostname);
            }
        });

        $this->step($domain, self::ERROR_CERTIFICATE, fn () => $ploi->requestTenantCertificate($domain->hostname, self::webhookUrl($domain)));

        $domain->update(['last_error' => null]);
    }

    /**
     * Signed URL that Ploi calls once the certificate is issued.
     */
    public static function webhookUrl(Domain $domain): string
    {
        return URL::temporarySignedRoute('ploi.certificate', now()->addHours(self::WEBHOOK_VALID_HOURS), ['domain' => $domain->id]);
    }

    /**
     * Runs one API step; on failure records the error code and rethrows so
     * the queue retries.
     *
     * @param  callable(): void  $call
     */
    private function step(Domain $domain, string $errorCode, callable $call): void
    {
        try {
            $call();
        } catch (Throwable $exception) {
            $domain->update(['last_error' => $errorCode]);

            throw $exception;
        }
    }
}
