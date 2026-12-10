<?php

namespace App\PageBuilder;

use Illuminate\Support\Facades\DB;

/**
 * Daily visits and conversions per page variant (`page_stats_daily`), one
 * cheap upsert per event.
 */
final class PageStats
{
    public static function recordVisit(int $variantId): void
    {
        self::increment($variantId, 'visits');
    }

    public static function recordConversion(int $variantId): void
    {
        self::increment($variantId, 'conversions');
    }

    /**
     * Whether a User-Agent looks like a crawler (not counted as a visit).
     */
    public static function isBot(?string $userAgent): bool
    {
        return $userAgent === null || $userAgent === '' || preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|headless/i', $userAgent) === 1;
    }

    private static function increment(int $variantId, string $column): void
    {
        DB::table('page_stats_daily')->upsert(
            [['page_variant_id' => $variantId, 'date' => now()->toDateString(), $column => 1]],
            ['page_variant_id', 'date'],
            [$column => DB::raw("{$column} + 1")],
        );
    }
}
