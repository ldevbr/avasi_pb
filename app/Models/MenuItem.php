<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A link of a menu: to a page of the site, an anchor, an external URL, or
 * none (a group for sub-items). Style "button" highlights it.
 */
#[Fillable(['menu_id', 'parent_id', 'position', 'label', 'link_type', 'page_id', 'anchor', 'url', 'new_tab', 'style', 'show_desktop', 'show_mobile'])]
class MenuItem extends Model
{
    use BelongsToAccount;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'new_tab' => 'boolean',
            'show_desktop' => 'boolean',
            'show_mobile' => 'boolean',
        ];
    }

    /**
     * @return HasMany<MenuItem, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('position');
    }
}
