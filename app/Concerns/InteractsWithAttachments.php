<?php

namespace App\Concerns;

use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Reusable attachments kit: registers a Media Library collection on the
 * private files disk. Models using it must implement `HasMedia`.
 */
trait InteractsWithAttachments
{
    use InteractsWithMedia;

    public function registerAttachmentCollection(string $collection = 'attachments', bool $singleFile = false): void
    {
        $registration = $this->addMediaCollection($collection)->useDisk(config('files.disk'));

        if ($singleFile) {
            $registration->singleFile();
        }
    }

    public function registerMediaCollections(): void
    {
        $this->registerAttachmentCollection();
    }
}
