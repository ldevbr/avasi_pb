<?php

namespace App\Support;

use App\Enums\FileEntryType;
use App\Models\FileEntry;

class UniqueFileEntryName
{
    /**
     * Returns `$name`, or `$name (2)`, `(3)`... when a non-trashed sibling
     * already uses it (case-insensitive). The counter goes before the
     * extension for files.
     */
    public static function resolve(?int $parentId, string $name, FileEntryType $type, ?int $ignoreId = null): string
    {
        $taken = FileEntry::query()
            ->where('parent_id', $parentId)
            ->when($parentId === null, fn ($query) => $query->whereNull('parent_id'))
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->pluck('name')
            ->map(fn (string $existing): string => mb_strtolower($existing))
            ->all();

        if (! in_array(mb_strtolower($name), $taken, true)) {
            return $name;
        }

        $extension = $type === FileEntryType::File ? pathinfo($name, PATHINFO_EXTENSION) : '';
        $base = $extension === '' ? $name : mb_substr($name, 0, -(mb_strlen($extension) + 1));

        for ($counter = 2; ; $counter++) {
            $candidate = $base." ({$counter})".($extension === '' ? '' : ".{$extension}");

            if (! in_array(mb_strtolower($candidate), $taken, true)) {
                return $candidate;
            }
        }
    }
}
