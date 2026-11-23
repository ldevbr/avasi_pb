<?php

namespace App\Actions;

use App\Models\FileEntry;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Soft deletes an entry and its non-trashed descendants with the same
 * `deleted_at` (log `file`/`folder`, event `deleted`).
 */
class TrashFileEntry
{
    public function handle(User $actor, FileEntry $entry): void
    {
        DB::transaction(function () use ($actor, $entry): void {
            $at = now();

            FileEntry::query()->whereIn('id', $entry->descendantIds())->update(['deleted_at' => $at]);
            FileEntry::query()->whereKey($entry->getKey())->update(['deleted_at' => $at]);

            activity($entry->isFolder() ? 'folder' : 'file')->causedBy($actor)->performedOn($entry)->event('deleted')
                ->withProperties(['name' => $entry->name])->log('deleted');
        });
    }
}
