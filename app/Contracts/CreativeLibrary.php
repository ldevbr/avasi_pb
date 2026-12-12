<?php

namespace App\Contracts;

/**
 * Ad library provider used to find competitors' ads. The official Meta Ad
 * Library API does not return commercial ads from Brazil, so a third-party
 * provider plugs in here. Each result is the ad in library shape:
 * external_id, advertiser, body, headline, cta, link, details_url,
 * platforms, is_active, started_at (Y-m-d), media_type, image_url and
 * video_url (the provider's https links, shown as is: media is never
 * downloaded).
 */
interface CreativeLibrary
{
    /**
     * Whether a provider is configured; without one the search is hidden.
     */
    public function isConfigured(): bool;

    /**
     * @return list<array<string, mixed>>
     */
    public function search(string $term, string $country, ?string $platform, bool $activeOnly): array;
}
