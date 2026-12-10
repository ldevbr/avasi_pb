<?php

namespace App\Actions;

use App\Enums\DomainStatus;
use App\Models\Domain;

/**
 * The hosting side serves the domain with its certificate: it becomes
 * active. Idempotent; only a verified (or already active) domain moves.
 */
class MarkDomainProvisioned
{
    public function handle(Domain $domain): Domain
    {
        if (! in_array($domain->status, [DomainStatus::Verified, DomainStatus::Active], true)) {
            return $domain;
        }

        $domain->update([
            'status' => DomainStatus::Active,
            'provisioned_at' => $domain->provisioned_at ?? now(),
            'last_error' => null,
        ]);

        return $domain;
    }
}
