<?php

namespace App\PageBuilder;

use App\Models\Form;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\Site;
use Illuminate\Support\Facades\Storage;

/**
 * Helpers available to component views as `$pb`: link targets, image URLs,
 * menus and forms of the site, and the editor flag. Built once per render;
 * menus and forms are loaded on first use.
 */
final class RenderContext
{
    /**
     * @var array<int, list<array<string, mixed>>>
     */
    private array $menus = [];

    /**
     * @var array<int, Form|null>
     */
    private array $forms = [];

    private bool $usesForms = false;

    /**
     * @param  array<int, string>  $pagePaths  page id => public path
     */
    public function __construct(
        public readonly Site $site,
        public readonly array $pagePaths = [],
        public readonly bool $editor = false,
        public readonly ?Page $page = null,
        public readonly ?PageVariant $variant = null,
    ) {}

    public static function forSite(Site $site, bool $editor = false, ?Page $page = null, ?PageVariant $variant = null): self
    {
        $paths = Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)
            ->where('site_id', $site->id)
            ->get(['id', 'path', 'is_home'])
            ->mapWithKeys(fn (Page $page): array => [$page->id => $page->is_home ? '/' : $page->path])
            ->all();

        return new self($site, $paths, $editor, $page, $variant);
    }

    /**
     * Where a link field points to, or null when it points nowhere.
     *
     * @param  array<string, mixed>|null  $link
     */
    public function href(?array $link): ?string
    {
        $target = $link['target'] ?? null;

        return match ($link['type'] ?? 'none') {
            'anchor' => is_string($target) && $target !== '' ? '#pb-'.$target : null,
            'page' => $this->pagePaths[(int) $target] ?? null,
            'url' => is_string($target) && BlockData::isSafeUrl($target) ? $target : null,
            default => null,
        };
    }

    /**
     * @param  array<string, mixed>|null  $link
     */
    public function opensInNewTab(?array $link): bool
    {
        return ($link['type'] ?? null) === 'url' && (bool) ($link['new_tab'] ?? false);
    }

    /**
     * @param  array<string, mixed>|null  $image
     */
    public function image(?array $image): ?string
    {
        $path = $image['path'] ?? null;

        return is_string($path) && $path !== '' ? Storage::disk('s3-public')->url($path) : null;
    }

    /**
     * Non-empty lines of a multi-line text (feature lists).
     *
     * @return list<string>
     */
    public function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text) ?: [])));
    }

    /**
     * Items of a menu of this site, ready to render: label, href, new_tab,
     * style, show_desktop, show_mobile and children. Without a menu, or with
     * an empty one, placeholder links stand in (like the sample texts), so a
     * new navigation or footer looks like its store thumbnail.
     *
     * @return list<array<string, mixed>>
     */
    public function menu(?int $menuId): array
    {
        if ($menuId !== null) {
            $this->menus[$menuId] ??= $this->loadMenu($menuId);
        }

        $items = $menuId === null ? [] : $this->menus[$menuId];

        return $items !== [] ? $items : $this->sampleMenu();
    }

    /**
     * A form of this site, or null. Marks the page as needing the form script.
     */
    public function form(?int $formId): ?Form
    {
        if ($formId === null) {
            return null;
        }

        $this->usesForms = true;

        return $this->forms[$formId] ??= Form::withoutGlobalScope(Form::ACCOUNT_SCOPE)->where('site_id', $this->site->id)->find($formId);
    }

    public function usesForms(): bool
    {
        return $this->usesForms;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadMenu(int $menuId): array
    {
        $menu = Menu::withoutGlobalScope(Menu::ACCOUNT_SCOPE)
            ->where('site_id', $this->site->id)
            ->with('rootItems')
            ->find($menuId);

        return $menu === null ? [] : $menu->rootItems->map(fn (MenuItem $item): array => $this->menuItem($item, withChildren: true))->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function sampleMenu(): array
    {
        return array_map(fn (int $number): array => [
            'label' => __("components.samples.menu_{$number}"),
            'href' => null,
            'new_tab' => false,
            'style' => 'link',
            'show_desktop' => true,
            'show_mobile' => true,
            'children' => [],
        ], range(1, 4));
    }

    /**
     * @return array<string, mixed>
     */
    private function menuItem(MenuItem $item, bool $withChildren): array
    {
        return [
            'label' => $item->label,
            'href' => match ($item->link_type) {
                'page' => $this->pagePaths[(int) $item->page_id] ?? null,
                'anchor' => filled($item->anchor) ? '#'.$item->anchor : null,
                'url' => BlockData::isSafeUrl((string) $item->url) ? $item->url : null,
                default => null,
            },
            'new_tab' => $item->new_tab,
            'style' => $item->style,
            'show_desktop' => $item->show_desktop,
            'show_mobile' => $item->show_mobile,
            'children' => $withChildren ? $item->children->map(fn (MenuItem $child): array => $this->menuItem($child, withChildren: false))->all() : [],
        ];
    }
}
