<?php

namespace App\Services;

use App\Contracts\DomainProvisioner;
use App\Jobs\DeprovisionPloiTenant;
use App\Jobs\ProvisionPloiTenant;
use App\Models\Domain;

/**
 * Production provisioner: each verified custom domain becomes a tenant of
 * the platform site on Ploi, with its own certificate. Everything runs in
 * queued jobs; the domain stays "verified" until Ploi confirms the
 * certificate through the signed webhook (or the HTTPS check sees it).
 */
class PloiDomainProvisioner implements DomainProvisioner
{
    public function provision(Domain $domain): void
    {
        ProvisionPloiTenant::dispatch($domain->id, $domain->account_id)->afterCommit();
    }

    public function deprovision(Domain $domain): void
    {
        DeprovisionPloiTenant::dispatch($domain->hostname)->afterCommit();
    }
}
