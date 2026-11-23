<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaUrl
{
    /**
     * Short-lived signed URL of the Laravel route that streams a private media.
     */
    public static function for(Media $media, bool $inline = false): string
    {
        return URL::temporarySignedRoute(
            'media.show',
            now()->addMinutes(config('files.signed_url_ttl_minutes')),
            ['media' => $media, 'inline' => (int) $inline],
        );
    }
}
