<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Str;

/**
 * Slugs that must be unique within some scope (accounts, a customer's sites).
 */
final class UniqueSlug
{
    /**
     * Slugs longer than this are cut, leaving room for a numeric suffix.
     */
    private const int BASE_MAX_LENGTH = 80;

    /**
     * Slug of `$text` (or `$fallback` when it has no sluggable characters),
     * with `-2`, `-3`... appended while `$isTaken($slug)` returns true.
     *
     * @param  Closure(string): bool  $isTaken
     */
    public static function from(string $text, string $fallback, Closure $isTaken): string
    {
        $base = rtrim(Str::substr(Str::slug($text), 0, self::BASE_MAX_LENGTH), '-');
        $base = $base === '' ? $fallback : $base;

        $slug = $base;
        $suffix = 2;

        while ($isTaken($slug)) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
