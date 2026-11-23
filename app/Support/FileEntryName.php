<?php

namespace App\Support;

/**
 * Normalises user-supplied file and folder names so they are safe to store
 * and to put in a Content-Disposition header.
 */
class FileEntryName
{
    public const int MAX_LENGTH = 255;

    public const int MAX_EXTENSION_LENGTH = 20;

    /**
     * Strips control characters, replaces path separators with `-`, trims
     * and caps the length at 255 characters keeping a short extension.
     */
    public static function sanitize(string $name): string
    {
        $name = (string) preg_replace('/[\x00-\x1F\x7F]/u', '', $name);
        $name = trim(str_replace(['/', '\\'], '-', $name));

        if ($name === '') {
            return __('files.default_name');
        }

        if (mb_strlen($name) <= self::MAX_LENGTH) {
            return $name;
        }

        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $suffix = $extension !== '' && mb_strlen($extension) <= self::MAX_EXTENSION_LENGTH ? '.'.$extension : '';

        return mb_substr($name, 0, self::MAX_LENGTH - mb_strlen($suffix)).$suffix;
    }
}
