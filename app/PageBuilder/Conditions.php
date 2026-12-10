<?php

namespace App\PageBuilder;

use Illuminate\Support\Str;

/**
 * The comparison operators shared by form rules and delivery rules.
 * Text comparisons ignore case and surrounding spaces; lists (multiple
 * choice) match when any of their values matches.
 */
final class Conditions
{
    public static function compare(mixed $actual, string $operator, string $expected): bool
    {
        if (is_array($actual)) {
            return match ($operator) {
                'empty' => $actual === [],
                'not_empty' => $actual !== [],
                'not_equals', 'not_contains', 'not_starts_with' => ! in_array(true, array_map(fn (mixed $item): bool => ! self::compare($item, $operator, $expected), $actual), true),
                default => in_array(true, array_map(fn (mixed $item): bool => self::compare($item, $operator, $expected), $actual), true),
            };
        }

        $actual = Str::lower(trim((string) $actual));
        $expected = Str::lower(trim($expected));

        return match ($operator) {
            'equals' => $actual === $expected,
            'not_equals' => $actual !== $expected,
            'contains' => $expected !== '' && str_contains($actual, $expected),
            'not_contains' => $expected === '' || ! str_contains($actual, $expected),
            'starts_with' => $expected !== '' && str_starts_with($actual, $expected),
            'not_starts_with' => $expected === '' || ! str_starts_with($actual, $expected),
            'empty' => $actual === '',
            'not_empty' => $actual !== '',
            default => false,
        };
    }
}
