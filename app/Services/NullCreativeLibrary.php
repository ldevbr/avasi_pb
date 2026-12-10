<?php

namespace App\Services;

use App\Contracts\CreativeLibrary;

/**
 * No ad library provider: searches are unavailable, creatives are added
 * by hand.
 */
class NullCreativeLibrary implements CreativeLibrary
{
    public function isConfigured(): bool
    {
        return false;
    }

    public function search(string $term, string $country, ?string $platform, bool $activeOnly): array
    {
        return [];
    }
}
