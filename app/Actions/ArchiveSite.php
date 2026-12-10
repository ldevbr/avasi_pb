<?php

namespace App\Actions;

use App\Enums\SiteStatus;
use App\Models\Site;

/**
 * Takes a site off the air: an archived site is not served on any domain.
 */
class ArchiveSite
{
    public function handle(Site $site): Site
    {
        $site->update(['status' => SiteStatus::Archived]);

        return $site;
    }
}
