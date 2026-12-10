<?php

namespace App\Actions;

use App\Enums\DomainRole;
use App\Models\Domain;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Makes an active domain the site's main address; the previous primary
 * becomes an alias.
 */
class MakeDomainPrimary
{
    public function handle(Domain $domain): Domain
    {
        if (! $domain->isActive()) {
            throw new InvalidArgumentException('Only an active domain can become primary.');
        }

        if ($domain->isPrimary()) {
            return $domain;
        }

        DB::transaction(function () use ($domain): void {
            Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)
                ->where('account_id', $domain->account_id)
                ->where('site_id', $domain->site_id)
                ->where('role', DomainRole::Primary)
                ->get()
                ->each(fn (Domain $previous): bool => $previous->update(['role' => DomainRole::Alias]));

            $domain->update(['role' => DomainRole::Primary]);
        });

        return $domain;
    }
}
