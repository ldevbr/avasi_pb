<?php

namespace App\Contracts;

use App\Models\Domain;

/**
 * Makes verified custom domains servable (virtual host and certificate) on
 * the hosting side. The driver comes from `platform.domain_provisioner`.
 */
interface DomainProvisioner
{
    /**
     * Provision a verified domain and mark it active once it is served. A
     * driver may finish asynchronously. Must be idempotent.
     */
    public function provision(Domain $domain): void;

    /**
     * Undo `provision()` for a domain being removed. Must be idempotent.
     */
    public function deprovision(Domain $domain): void;
}
