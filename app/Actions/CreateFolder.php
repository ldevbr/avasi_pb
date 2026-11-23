<?php

namespace App\Actions;

use App\Enums\FileEntryType;
use App\Models\FileEntry;
use App\Models\User;
use App\Support\FileEntryName;
use App\Support\UniqueFileEntryName;

/**
 * Creates a folder (log `folder`, event `created`).
 */
class CreateFolder
{
    public function handle(User $actor, ?FileEntry $parent, string $name): FileEntry
    {
        $folder = FileEntry::query()->create([
            'parent_id' => $parent?->getKey(),
            'type' => FileEntryType::Folder,
            'name' => UniqueFileEntryName::resolve($parent?->getKey(), FileEntryName::sanitize($name), FileEntryType::Folder),
            'created_by' => $actor->getKey(),
        ]);

        activity('folder')->causedBy($actor)->performedOn($folder)->event('created')
            ->withProperties(['name' => $folder->name])->log('created');

        return $folder;
    }
}
