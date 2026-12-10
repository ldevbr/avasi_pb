<?php

namespace App\Support;

/**
 * Hosts the platform answers on itself (panel, admin, base domain, CNAME
 * target, reserved subdomains) versus customer site hosts, read from
 * `config/platform.php`. Every comparison goes through `Hostname::normalize()`.
 */
final class PlatformHosts
{
    public static function baseDomain(): string
    {
        return Hostname::normalize((string) config('platform.base_domain'));
    }

    public static function panelHost(): string
    {
        return Hostname::normalize((string) config('platform.panel_host'));
    }

    public static function adminHost(): string
    {
        return Hostname::normalize((string) config('platform.admin_host'));
    }

    /**
     * Host custom domains must CNAME to.
     */
    public static function cnameTarget(): string
    {
        return Hostname::normalize((string) config('platform.cname_target'));
    }

    /**
     * IP addresses custom domains may point to with A/AAAA records.
     *
     * @return list<string>
     */
    public static function acceptedIps(): array
    {
        return array_values((array) config('platform.accepted_ips'));
    }

    public static function isPanelHost(string $host): bool
    {
        return Hostname::normalize($host) === self::panelHost();
    }

    /**
     * Whether `$host` is the base domain or one of its subdomains.
     */
    public static function isWithinBaseDomain(string $host): bool
    {
        $host = Hostname::normalize($host);
        $base = self::baseDomain();

        return $host === $base || str_ends_with($host, '.'.$base);
    }

    /**
     * Whether `$host` belongs to the platform itself and must never be
     * served as a customer site.
     */
    public static function isPlatformHost(string $host): bool
    {
        $host = Hostname::normalize($host);
        $base = self::baseDomain();

        if (in_array($host, [$base, self::panelHost(), self::adminHost(), self::cnameTarget()], true)) {
            return true;
        }

        foreach ((array) config('platform.reserved_subdomains') as $label) {
            if ($host === $label.'.'.$base) {
                return true;
            }
        }

        return false;
    }

    /**
     * Absolute URL of `$path` on `$hostname`, using the scheme and port of
     * `app.url` (so local sites keep the Sail port).
     */
    public static function url(string $hostname, string $path = '/'): string
    {
        $appUrl = (string) config('app.url');
        $scheme = parse_url($appUrl, PHP_URL_SCHEME) ?: 'https';
        $port = parse_url($appUrl, PHP_URL_PORT);

        return $scheme.'://'.$hostname.($port ? ':'.$port : '').'/'.ltrim($path, '/');
    }
}
