<?php

namespace App\Actions;

use App\Models\Menu;
use App\Models\Site;
use Illuminate\Validation\ValidationException;

/**
 * Creates an empty menu on a site.
 */
class CreateMenu
{
    public function handle(Site $site, string $name): Menu
    {
        $name = trim($name);

        if ($name === '' || mb_strlen($name) > 60) {
            throw ValidationException::withMessages(['name' => __('menus.validation.name')]);
        }

        $menu = new Menu(['site_id' => $site->id, 'name' => $name]);
        $menu->account_id = $site->account_id;
        $menu->save();

        return $menu;
    }
}
