<?php

namespace App\Actions;

use App\Models\FileEntry;
use App\Models\User;
use App\Support\UniqueFileEntryName;
use InvalidArgumentException;

/**
 * Moves an entry to another folder, or to the root when `$target` is null
 * (log `file`/`folder`, event `moved`).
 */
class MoveFileEntry
{
    public function handle(User $actor, FileEntry $entry, ?FileEntry $target): FileEntry
    {
        if ($target !== null) {
            if (! $target->isFolder()) {
                throw new InvalidArgumentException(__('files.errors.target_not_folder'));
            }

            if ($target->is($entry) || in_array($target->getKey(), $entry->descendantIds(), true)) {
                throw new InvalidArgumentException(__('files.errors.move_into_self'));
            }
        }

        $entry->update([
            'parent_id' => $target?->getKey(),
            'name' => UniqueFileEntryName::resolve($target?->getKey(), $entry->name, $entry->type, $entry->getKey()),
        ]);

        activity($entry->isFolder() ? 'folder' : 'file')->causedBy($actor)->performedOn($entry)->event('moved')
            ->withProperties(['name' => $entry->name, 'parent_id' => $target?->getKey()])->log('moved');

        return $entry;
    }
}
