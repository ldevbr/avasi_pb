<?php

namespace App\Actions;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\PageBuilder\BlockData;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Replaces the items of a menu with `$items` (two levels: items and their
 * `children`), in the given order. Pages must belong to the menu's site.
 */
class SaveMenuItems
{
    /**
     * Link types of a menu item.
     *
     * @var list<string>
     */
    public const array LINK_TYPES = ['page', 'anchor', 'url', 'none'];

    /**
     * @param  list<array<string, mixed>>  $items
     */
    public function handle(Menu $menu, array $items): Menu
    {
        $items = array_values($items);
        $this->validate($menu, $items, 'items');

        DB::transaction(function () use ($menu, $items): void {
            $menu->items()->delete();

            foreach ($items as $position => $item) {
                $parent = $this->create($menu, $item, $position, null);

                foreach (array_values($item['children'] ?? []) as $childPosition => $child) {
                    $this->create($menu, $child, $childPosition, $parent->id);
                }
            }

            $menu->touch();
        });

        return $menu;
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function validate(Menu $menu, array $items, string $path, bool $nested = false): void
    {
        foreach ($items as $index => $item) {
            $key = "{$path}.{$index}";
            $label = trim((string) ($item['label'] ?? ''));
            $type = $item['link_type'] ?? 'none';

            $error = match (true) {
                $label === '' || mb_strlen($label) > 60 => ["{$key}.label", 'menus.validation.label'],
                ! in_array($type, self::LINK_TYPES, true) => ["{$key}.link_type", 'menus.validation.link'],
                $type === 'page' && ! Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)->where('site_id', $menu->site_id)->whereKey($item['page_id'] ?? 0)->exists() => ["{$key}.page_id", 'menus.validation.link'],
                $type === 'url' && ! BlockData::isSafeUrl((string) ($item['url'] ?? '')) => ["{$key}.url", 'menus.validation.link'],
                $type === 'anchor' && preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', ltrim((string) ($item['anchor'] ?? ''), '#')) !== 1 => ["{$key}.anchor", 'menus.validation.anchor'],
                $nested && ($item['children'] ?? []) !== [] => ["{$key}.children", 'menus.validation.depth'],
                default => null,
            };

            if ($error !== null) {
                throw ValidationException::withMessages([$error[0] => __($error[1])]);
            }

            if (! $nested) {
                $this->validate($menu, array_values($item['children'] ?? []), "{$key}.children", nested: true);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function create(Menu $menu, array $item, int $position, ?int $parentId): MenuItem
    {
        $type = $item['link_type'] ?? 'none';

        $menuItem = new MenuItem([
            'parent_id' => $parentId,
            'position' => $position,
            'label' => trim((string) $item['label']),
            'link_type' => $type,
            'page_id' => $type === 'page' ? (int) $item['page_id'] : null,
            'anchor' => $type === 'anchor' ? ltrim((string) $item['anchor'], '#') : null,
            'url' => $type === 'url' ? (string) $item['url'] : null,
            'new_tab' => $type === 'url' && (bool) ($item['new_tab'] ?? false),
            'style' => ($item['style'] ?? 'link') === 'button' ? 'button' : 'link',
            'show_desktop' => (bool) ($item['show_desktop'] ?? true),
            'show_mobile' => (bool) ($item['show_mobile'] ?? true),
        ]);
        $menuItem->account_id = $menu->account_id;
        $menu->items()->save($menuItem);

        return $menuItem;
    }
}
