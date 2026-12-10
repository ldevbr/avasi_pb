<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Page addresses: lowercase slug segments with a leading slash
 * (`/oferta`, `/cursos/ingles`).
 */
final class PagePath
{
    /**
     * First segments the platform answers on itself on every host.
     *
     * @var list<string>
     */
    private const array RESERVED = ['up', 'build', 'storage', 'vendor', 'livewire', 'css', 'js', 'fonts'];

    /**
     * `/oferta-especial` from `Oferta Especial`; null when nothing is left.
     */
    public static function normalize(string $path): ?string
    {
        $segments = array_values(array_filter(array_map(
            fn (string $segment): string => Str::slug($segment),
            explode('/', $path),
        )));

        return $segments === [] ? null : '/'.implode('/', $segments);
    }

    public static function isReserved(string $path): bool
    {
        $first = explode('/', ltrim($path, '/'))[0];

        return in_array($first, self::RESERVED, true) || str_starts_with($first, 'livewire');
    }
}
