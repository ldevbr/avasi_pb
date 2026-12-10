<?php

namespace App\Services;

use App\Contracts\DnsResolver;

/**
 * Resolves through the system resolver (`dns_get_record`). A failed lookup
 * counts as "no records".
 */
class SystemDnsResolver implements DnsResolver
{
    public function cnameTargets(string $hostname): array
    {
        return array_values(array_map(
            fn (array $record): string => (string) $record['target'],
            $this->records($hostname, DNS_CNAME),
        ));
    }

    public function ipAddresses(string $hostname): array
    {
        return array_values(array_map(
            fn (array $record): string => (string) ($record['ip'] ?? $record['ipv6']),
            $this->records($hostname, DNS_A | DNS_AAAA),
        ));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function records(string $hostname, int $type): array
    {
        $records = @dns_get_record($hostname, $type);

        return is_array($records) ? array_values($records) : [];
    }
}
