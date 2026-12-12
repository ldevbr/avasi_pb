<?php

namespace App\Support;

/**
 * HMAC-SHA256 of "{timestamp}.{body}" with the secret shared with the
 * automation service, sent in both directions as `X-Automation-Timestamp`
 * and `X-Automation-Signature: sha256=<hex>`. Old timestamps are refused so
 * a captured request cannot be replayed later.
 */
final class AutomationSignature
{
    public const string TIMESTAMP_HEADER = 'X-Automation-Timestamp';

    public const string SIGNATURE_HEADER = 'X-Automation-Signature';

    public const int TOLERANCE_SECONDS = 300;

    public static function sign(string $body, int $timestamp, string $secret): string
    {
        return 'sha256='.hash_hmac('sha256', $timestamp.'.'.$body, $secret);
    }

    /**
     * @return array<string, string>
     */
    public static function headers(string $body, string $secret, ?int $timestamp = null): array
    {
        $timestamp ??= time();

        return [
            self::TIMESTAMP_HEADER => (string) $timestamp,
            self::SIGNATURE_HEADER => self::sign($body, $timestamp, $secret),
        ];
    }

    public static function isValid(string $body, ?string $timestamp, ?string $signature, string $secret): bool
    {
        if ($secret === '' || $timestamp === null || $signature === null || preg_match('/^\d{1,12}$/D', $timestamp) !== 1) {
            return false;
        }

        if (abs(time() - (int) $timestamp) > self::TOLERANCE_SECONDS) {
            return false;
        }

        return hash_equals(self::sign($body, (int) $timestamp, $secret), $signature);
    }
}
