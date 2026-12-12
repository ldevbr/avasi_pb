<?php

namespace App\Actions;

use App\Enums\CreativeOwner;
use App\Enums\CreativeResult;
use App\Models\Creative;
use App\PageBuilder\BlockData;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Validation and cleanup of creative attributes, shared by manual entry,
 * classification and provider results.
 */
final class CreativeData
{
    /**
     * Content fields (what the ad shows).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function content(array $data): array
    {
        $data = array_map(fn (mixed $value): mixed => is_string($value) ? trim($value) : $value, $data);
        $data['platforms'] = array_values(array_intersect(Creative::PLATFORMS, (array) ($data['platforms'] ?? [])));

        $valid = Validator::make($data, [
            'external_id' => ['nullable', 'string', 'max:120'],
            'advertiser' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:5000'],
            'headline' => ['nullable', 'string', 'max:255'],
            'cta' => ['nullable', 'string', 'max:60'],
            'link' => ['nullable', 'string', 'max:2048'],
            'details_url' => ['nullable', 'string', 'max:2048'],
            'platforms' => ['array'],
            'is_active' => ['boolean'],
            'started_at' => ['nullable', 'date'],
            'media_type' => ['nullable', Rule::in(Creative::MEDIA_TYPES)],
        ], [], [
            'advertiser' => __('creatives.fields.advertiser'),
        ])->validate();

        foreach (['link', 'details_url'] as $field) {
            if (filled($valid[$field] ?? null) && ! self::isWebUrl($valid[$field])) {
                throw ValidationException::withMessages([$field => __('creatives.validation.url')]);
            }
        }

        return [
            'external_id' => ($valid['external_id'] ?? null) ?: null,
            'advertiser' => $valid['advertiser'],
            'body' => ($valid['body'] ?? null) ?: null,
            'headline' => ($valid['headline'] ?? null) ?: null,
            'cta' => ($valid['cta'] ?? null) ?: null,
            'link' => ($valid['link'] ?? null) ?: null,
            'details_url' => ($valid['details_url'] ?? null) ?: null,
            'platforms' => $valid['platforms'],
            'is_active' => (bool) ($valid['is_active'] ?? true),
            'started_at' => ($valid['started_at'] ?? null) ?: null,
            'media_type' => ($valid['media_type'] ?? null) ?: null,
        ];
    }

    /**
     * Classification fields (how the customer reads the ad).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function classification(array $data): array
    {
        $data['tags'] = array_values(array_unique(array_filter(array_map(fn (mixed $tag): string => mb_substr(trim((string) $tag), 0, 40), (array) ($data['tags'] ?? [])))));

        $valid = Validator::make($data, [
            'owner' => ['required', Rule::enum(CreativeOwner::class)],
            'hook' => ['nullable', 'string', 'max:60'],
            'angle' => ['nullable', 'string', 'max:60'],
            'tags' => ['array', 'max:12'],
            'result' => ['nullable', Rule::enum(CreativeResult::class)],
        ])->validate();

        return [
            'owner' => $valid['owner'],
            'hook' => filled($valid['hook'] ?? null) ? trim($valid['hook']) : null,
            'angle' => filled($valid['angle'] ?? null) ? trim($valid['angle']) : null,
            'tags' => $valid['tags'] ?: null,
            'result' => ($valid['result'] ?? null) ?: null,
        ];
    }

    /**
     * A provider's image or video link, shown as is on the card: only a safe
     * https URL is kept, anything else means no media (the ad stays valid).
     */
    public static function mediaUrl(mixed $url): ?string
    {
        $url = is_string($url) ? trim($url) : '';

        return $url !== '' && mb_strlen($url) <= 2048 && str_starts_with(strtolower($url), 'https://') && self::isWebUrl($url) ? $url : null;
    }

    private static function isWebUrl(string $url): bool
    {
        return preg_match('#^https?://#i', $url) === 1 && BlockData::isSafeUrl($url);
    }
}
