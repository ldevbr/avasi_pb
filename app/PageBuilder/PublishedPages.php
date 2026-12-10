<?php

namespace App\PageBuilder;

use App\Models\Domain;
use App\Models\Page;
use App\Models\PageVariant;
use Illuminate\Support\Facades\Cache;

/**
 * HTML of the published version of a page, cached so a visit does not
 * render Blade. The cache key changes with the version, the theme, the
 * site's pages, menus and forms and the host, so publishing or editing them
 * never needs an explicit invalidation.
 */
final class PublishedPages
{
    public function __construct(private readonly PageRenderer $renderer) {}

    public function html(Domain $domain, Page $page, PageVariant $variant, string $root): ?string
    {
        $version = $variant->publishedVersion;

        if ($version === null) {
            return null;
        }

        $site = $page->site;

        $key = implode(':', [
            'pb-page',
            $version->id,
            $version->updated_at?->timestamp,
            $site->themeRecord?->updated_at?->timestamp ?? 0,
            $site->pages()->max('updated_at'),
            $site->menus()->max('updated_at'),
            $site->forms()->max('updated_at'),
            $domain->isTemporary() ? 'noindex' : 'index',
            md5($root),
        ]);

        return Cache::remember($key, now()->addDay(), fn (): string => $this->renderer->renderDocument(
            $site,
            $page,
            $version->blocks ?? [],
            RenderContext::forSite($site, page: $page, variant: $variant),
            noindex: $domain->isTemporary(),
        ));
    }
}
