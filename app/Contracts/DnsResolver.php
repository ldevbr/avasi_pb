<?php

namespace App\Contracts;

/**
 * DNS lookups used to verify custom domains. Tests bind a fake.
 */
interface DnsResolver
{
    /**
     * Targets of the CNAME records of `$hostname`.
     *
     * @return list<string>
     */
    public function cnameTargets(string $hostname): array;

    /**
     * IPv4 and IPv6 addresses `$hostname` resolves to (A and AAAA records).
     *
     * @return list<string>
     */
    public function ipAddresses(string $hostname): array;
}
