<?php

namespace App\Actions;

use App\Contracts\DomainProvisioner;
use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Models\Domain;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Removes a custom domain from its site. The temporary domain is never
 * removable; when the primary is removed, the temporary one takes over.
 */
class RemoveDomain
{
    public function __construct(private readonly DomainProvisioner $provisioner) {}

    public function handle(Domain $domain): void
    {
        if ($domain->isTemporary()) {
            throw new InvalidArgumentException('The temporary domain cannot be removed.');
        }

        DB::transaction(function () use ($domain): void {
            if ($domain->isPrimary()) {
                Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)
                    ->where('account_id', $domain->account_id)
                    ->where('site_id', $domain->site_id)
                    ->where('kind', DomainKind::Temporary)
                    ->first()
                    ?->update(['role' => DomainRole::Primary]);
            }

            $this->provisioner->deprovision($domain);
            $domain->delete();
        });
    }
}
