<?php

namespace App\Actions;

use App\Models\Site;
use InvalidArgumentException;

/**
 * Renames a site. The slug stays stable.
 */
class UpdateSite
{
    public function handle(Site $site, string $name): Site
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('A site needs a name.');
        }

        $site->update(['name' => $name]);

        return $site;
    }
}
