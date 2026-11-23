<?php

namespace App\Support;

class FileTypeRules
{
    /**
     * Extensions of executable code that can never be uploaded.
     *
     * @var list<string>
     */
    public const array BLOCKED_EXTENSIONS = [
        'php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'php7', 'php8', 'phps', 'cgi', 'pl', 'py', 'rb',
        'sh', 'bash', 'bat', 'cmd', 'com', 'exe', 'msi', 'dll', 'jar', 'js', 'mjs', 'vbs', 'ps1', 'htaccess',
        'scr', 'hta', 'wsf', 'vbe', 'jse', 'pif', 'cpl', 'reg', 'msp', 'lnk',
    ];

    /**
     * @var list<string>
     */
    public const array INLINE_MIME_TYPES = [
        'image/png', 'image/jpeg', 'image/webp', 'image/gif', 'application/pdf',
    ];

    /**
     * Whether any dot-separated segment after the first is a blocked
     * extension (so `x.php.jpg` is blocked), or the name itself is `.htaccess`.
     */
    public static function isBlocked(string $filename): bool
    {
        $segments = explode('.', strtolower(trim($filename)));
        $first = array_shift($segments);

        if ($first === '') {
            $first = array_shift($segments);
            $segments[] = $first;
        }

        return array_intersect($segments, self::BLOCKED_EXTENSIONS) !== [];
    }

    public static function canPreviewInline(?string $mime): bool
    {
        return $mime !== null && in_array(strtolower($mime), self::INLINE_MIME_TYPES, true);
    }
}
