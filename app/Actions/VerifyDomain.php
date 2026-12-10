<?php

namespace App\Actions;

use App\Contracts\DnsResolver;
use App\Contracts\DomainProvisioner;
use App\Enums\DomainStatus;
use App\Models\Domain;
use App\Notifications\DomainFailing;
use App\Notifications\DomainVerified;
use App\Support\Hostname;
use App\Support\PlatformHosts;
use Illuminate\Support\Facades\Notification;

/**
 * Checks whether a custom domain points to the platform (CNAME to the
 * target, or A/AAAA to an accepted IP). Pointing: verified, then the
 * provisioner makes it active. Not pointing: failing, with `last_error`.
 * The account owners are notified only when the state changes.
 */
class VerifyDomain
{
    /**
     * Code stored in `last_error` when the DNS does not point to the platform.
     */
    public const string ERROR_DNS_NOT_POINTING = 'dns_not_pointing';

    public function __construct(
        private readonly DnsResolver $dns,
        private readonly DomainProvisioner $provisioner,
    ) {}

    public function handle(Domain $domain): Domain
    {
        if ($domain->isTemporary()) {
            return $domain;
        }

        $previousStatus = $domain->status;

        if (! $this->pointsToPlatform($domain->hostname)) {
            $domain->update([
                'status' => DomainStatus::Failing,
                'last_checked_at' => now(),
                'last_error' => self::ERROR_DNS_NOT_POINTING,
            ]);

            if ($previousStatus !== DomainStatus::Failing) {
                $this->notifyOwners($domain, DomainFailing::class);
            }

            return $domain;
        }

        $domain->update([
            'status' => $previousStatus === DomainStatus::Active ? DomainStatus::Active : DomainStatus::Verified,
            'verified_at' => $domain->verified_at ?? now(),
            'last_checked_at' => now(),
            'last_error' => null,
        ]);

        if ($previousStatus !== DomainStatus::Active) {
            $this->provisioner->provision($domain);
        }

        if (in_array($previousStatus, [DomainStatus::Pending, DomainStatus::Failing], true)) {
            $this->notifyOwners($domain, DomainVerified::class);
        }

        return $domain;
    }

    private function pointsToPlatform(string $hostname): bool
    {
        $cnameTargets = array_map(Hostname::normalize(...), $this->dns->cnameTargets($hostname));

        if (in_array(PlatformHosts::cnameTarget(), $cnameTargets, true)) {
            return true;
        }

        $acceptedIps = PlatformHosts::acceptedIps();

        return $acceptedIps !== [] && array_intersect($acceptedIps, $this->dns->ipAddresses($hostname)) !== [];
    }

    /**
     * @param  class-string<DomainVerified|DomainFailing>  $notification
     */
    private function notifyOwners(Domain $domain, string $notification): void
    {
        Notification::send(
            $domain->account->users()->where('is_active', true)->get(),
            new $notification($domain->site_id, $domain->hostname, $domain->site->name),
        );
    }
}
