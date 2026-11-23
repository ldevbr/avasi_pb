<?php

namespace App\Actions;

use App\Models\FileEntry;
use App\Models\User;
use App\Support\FileEntryName;
use App\Support\FileTypeRules;
use App\Support\UniqueFileEntryName;
use InvalidArgumentException;

/**
 * Renames a file or folder (log `file`/`folder`, event `renamed`).
 */
class RenameFileEntry
{
    public function handle(User $actor, FileEntry $entry, string $name): FileEntry
    {
        $name = FileEntryName::sanitize($name);

        if (! $entry->isFolder() && FileTypeRules::isBlocked($name)) {
            throw new InvalidArgumentException(__('files.errors.blocked_type'));
        }

        $old = $entry->name;
        $entry->update([
            'name' => UniqueFileEntryName::resolve($entry->parent_id, $name, $entry->type, $entry->getKey()),
        ]);

        activity($entry->isFolder() ? 'folder' : 'file')->causedBy($actor)->performedOn($entry)->event('renamed')
            ->withProperties(['old' => $old, 'name' => $entry->name])->log('renamed');

        return $entry;
    }
}
