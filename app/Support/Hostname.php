<?php

namespace App\Support;

/**
 * The single place where hostnames are normalized and validated. Every
 * hostname stored in `domains` and every incoming `Host` is normalized here
 * before it is compared.
 */
final class Hostname
{
    /**
     * Lowercase ASCII hostname without scheme, port, path or trailing dot;
     * internationalized names become punycode.
     */
    public static function normalize(string $host): string
    {
        $host = trim($host);

        if (str_contains($host, '://')) {
            $host = (string) parse_url($host, PHP_URL_HOST);
        }

        $host = preg_split('#[/?\#]#', $host, 2)[0];
        $host = (string) preg_replace('/:\d*$/', '', $host);
        $host = mb_strtolower(rtrim($host, '.'));

        if (preg_match('/[^\x20-\x7e]/', $host) === 1) {
            $ascii = idn_to_ascii($host, IDNA_NONTRANSITIONAL_TO_ASCII, INTL_IDNA_VARIANT_UTS46);
            $host = $ascii === false ? $host : $ascii;
        }

        return $host;
    }

    /**
     * Whether `$host` (already normalized) is a public hostname a customer
     * can point to the platform: at least two labels, no IP address, valid
     * labels and a non-numeric top-level domain.
     */
    public static function isValid(string $host): bool
    {
        if ($host === '' || strlen($host) > 253 || ! str_contains($host, '.')) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
            return false;
        }

        $labels = explode('.', $host);

        return ! ctype_digit(end($labels));
    }
}
