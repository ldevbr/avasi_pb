<?php

namespace App\Actions;

use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Models\Domain;
use App\Models\Site;
use App\Support\Hostname;
use App\Support\PlatformHosts;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/**
 * Adds a customer's own domain to a site as alias or redirect, pending DNS
 * verification (`VerifyDomain`). It becomes primary only once active.
 */
class AddCustomDomain
{
    /**
     * Translation key of the reason `$hostname` cannot be added, or null
     * when it can. Shared with the form so both give the same message.
     */
    public static function rejectionReason(string $hostname): ?string
    {
        $hostname = Hostname::normalize($hostname);

        if (! Hostname::isValid($hostname)) {
            return 'domains.validation.invalid';
        }

        if (PlatformHosts::isWithinBaseDomain($hostname) || PlatformHosts::isPlatformHost($hostname)) {
            return 'domains.validation.platform';
        }

        if (Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)->where('hostname', $hostname)->exists()) {
            return 'domains.validation.taken';
        }

        return null;
    }

    public function handle(Site $site, string $hostname, DomainRole $role = DomainRole::Alias): Domain
    {
        if ($role === DomainRole::Primary) {
            throw new InvalidArgumentException('A custom domain becomes primary only once it is active.');
        }

        $reason = self::rejectionReason($hostname);

        if ($reason !== null) {
            throw ValidationException::withMessages(['hostname' => __($reason)]);
        }

        $domain = new Domain([
            'hostname' => Hostname::normalize($hostname),
            'kind' => DomainKind::Custom,
            'role' => $role,
            'status' => DomainStatus::Pending,
        ]);
        $domain->account_id = $site->account_id;
        $site->domains()->save($domain);

        return $domain;
    }
}
