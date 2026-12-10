<?php

namespace App\Actions;

use App\Enums\CreativeSource;
use App\Models\Creative;

/**
 * Classifies a creative (owner, hook, angle, tags, result). Content is
 * editable only for creatives added by hand; synced ones mirror the source.
 */
class UpdateCreative
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Creative $creative, array $data): Creative
    {
        $attributes = CreativeData::classification($data);

        if ($creative->source === CreativeSource::Manual && array_key_exists('advertiser', $data)) {
            $content = CreativeData::content($data);
            unset($content['external_id']);
            $attributes += $content;
        }

        $creative->update($attributes);

        return $creative;
    }
}
