<?php

namespace App\Support;

use App\Contracts\DnsResolver;

/**
 * Webhook destinations chosen by customers. Only public http(s) hosts are
 * allowed: an address that resolves to a private, loopback or reserved IP
 * (the platform's own network, cloud metadata) is refused, before saving
 * and again before each delivery.
 */
final class WebhookUrl
{
    public static function isWellFormed(string $url): bool
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = (string) parse_url($url, PHP_URL_HOST);

        return in_array($scheme, ['http', 'https'], true)
            && filter_var($url, FILTER_VALIDATE_URL) !== false
            && $host !== ''
            && ! in_array(strtolower($host), ['localhost'], true)
            && ! preg_match('/\.(localhost|local|internal|test)$/i', $host);
    }

    public static function isAllowed(string $url, DnsResolver $dns): bool
    {
        if (! self::isWellFormed($url)) {
            return false;
        }

        $host = trim((string) parse_url($url, PHP_URL_HOST), '[]');
        $addresses = filter_var($host, FILTER_VALIDATE_IP) !== false ? [$host] : $dns->ipAddresses($host);

        if ($addresses === []) {
            return false;
        }

        foreach ($addresses as $address) {
            if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return false;
            }
        }

        return true;
    }
}
