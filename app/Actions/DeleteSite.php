<?php

namespace App\Actions;

use App\Contracts\DomainProvisioner;
use App\Models\Site;
use Illuminate\Support\Facades\DB;

/**
 * Deletes a site and its domains, deprovisioning the custom ones.
 */
class DeleteSite
{
    public function __construct(private readonly DomainProvisioner $provisioner) {}

    public function handle(Site $site): void
    {
        DB::transaction(function () use ($site): void {
            foreach ($site->domains as $domain) {
                if (! $domain->isTemporary()) {
                    $this->provisioner->deprovision($domain);
                }

                $domain->delete();
            }

            $site->delete();
        });
    }
}
