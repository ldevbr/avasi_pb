<?php

namespace App\Actions;

use App\Models\Site;
use App\Models\SiteTheme;
use App\PageBuilder\Theme;

/**
 * Puts a site back on the default theme.
 */
class ResetSiteTheme
{
    public function handle(Site $site): Theme
    {
        SiteTheme::query()->where('site_id', $site->id)->first()?->delete();

        return Theme::defaults();
    }
}
