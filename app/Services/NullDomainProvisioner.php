<?php

namespace App\Services;

use App\Contracts\DomainProvisioner;
use App\Enums\DomainStatus;
use App\Models\Domain;

/**
 * Provisioner without a hosting provider: the web server already answers
 * for every host, so a verified domain is active right away.
 */
class NullDomainProvisioner implements DomainProvisioner
{
    public function provision(Domain $domain): void
    {
        $domain->update(['status' => DomainStatus::Active]);
    }

    public function deprovision(Domain $domain): void {}
}
