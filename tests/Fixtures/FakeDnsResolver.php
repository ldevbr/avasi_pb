<?php

namespace Tests\Fixtures;

use App\Contracts\DnsResolver;

/**
 * DNS answers given per hostname; anything else resolves to nothing.
 */
class FakeDnsResolver implements DnsResolver
{
    /**
     * @param  array<string, list<string>>  $cnames
     * @param  array<string, list<string>>  $ips
     */
    public function __construct(
        private readonly array $cnames = [],
        private readonly array $ips = [],
    ) {}

    public function cnameTargets(string $hostname): array
    {
        return $this->cnames[$hostname] ?? [];
    }

    public function ipAddresses(string $hostname): array
    {
        return $this->ips[$hostname] ?? [];
    }
}
