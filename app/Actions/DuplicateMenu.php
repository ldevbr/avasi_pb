<?php

namespace App\Actions;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;

/**
 * Copies a menu with all its items.
 */
class DuplicateMenu
{
    public function __construct(private readonly CreateMenu $createMenu, private readonly SaveMenuItems $saveMenuItems) {}

    public function handle(Menu $menu): Menu
    {
        return DB::transaction(function () use ($menu): Menu {
            $copy = $this->createMenu->handle($menu->site, mb_substr($menu->name.' '.__('pages.copy_suffix'), 0, 60));

            $items = $menu->rootItems()->get()->map(fn (MenuItem $item): array => [
                ...$item->only(['label', 'link_type', 'page_id', 'anchor', 'url', 'new_tab', 'style', 'show_desktop', 'show_mobile']),
                'children' => $item->children->map(fn (MenuItem $child): array => $child->only(['label', 'link_type', 'page_id', 'anchor', 'url', 'new_tab', 'style', 'show_desktop', 'show_mobile']))->all(),
            ])->all();

            return $this->saveMenuItems->handle($copy, $items);
        });
    }
}
