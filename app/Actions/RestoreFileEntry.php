<?php

namespace App\Actions;

use App\Models\FileEntry;
use App\Models\User;
use App\Support\UniqueFileEntryName;
use Illuminate\Support\Facades\DB;

/**
 * Restores an entry with the descendants trashed together; goes to the root
 * when the parent is still trashed (log `file`/`folder`, event `restored`).
 */
class RestoreFileEntry
{
    public function handle(User $actor, FileEntry $entry): void
    {
        DB::transaction(function () use ($actor, $entry): void {
            $deletedAt = $entry->deleted_at;

            FileEntry::onlyTrashed()
                ->whereIn('id', $entry->descendantIds())
                ->where('deleted_at', $deletedAt)
                ->update(['deleted_at' => null]);

            $parentId = $entry->parent_id;

            if ($parentId !== null && FileEntry::withTrashed()->find($parentId)?->trashed()) {
                $parentId = null;
            }

            $entry->parent_id = $parentId;
            $entry->name = UniqueFileEntryName::resolve($parentId, $entry->name, $entry->type, $entry->getKey());
            $entry->deleted_at = null;
            $entry->save();

            activity($entry->isFolder() ? 'folder' : 'file')->causedBy($actor)->performedOn($entry)->event('restored')
                ->withProperties(['name' => $entry->name])->log('restored');
        });
    }
}
