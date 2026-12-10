<?php

namespace App\Actions;

use App\Enums\DomainStatus;
use App\Models\Domain;
use App\Models\Site;
use App\Support\Hostname;
use App\Support\PlatformHosts;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Finds what a public request host serves: the active domain with that
 * exact hostname whose site is not archived. Runs before any account is
 * known, so it queries across accounts on purpose; the caller then sets the
 * current account from the domain.
 */
class ResolveSiteDomain
{
    public function handle(string $host): ?Domain
    {
        $host = Hostname::normalize($host);

        if (PlatformHosts::isPlatformHost($host)) {
            return null;
        }

        $domain = Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)
            ->with(['site' => fn (BelongsTo $site) => $site->withoutGlobalScope(Site::ACCOUNT_SCOPE)])
            ->where('hostname', $host)
            ->where('status', DomainStatus::Active)
            ->first();

        if ($domain === null || $domain->site === null || $domain->site->isArchived()) {
            return null;
        }

        return $domain;
    }
}
