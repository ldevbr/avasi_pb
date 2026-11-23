<?php

namespace App\Actions;

use App\Models\FileEntry;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Permanently deletes a trashed entry, its descendants and their stored
 * objects (log `file`/`folder`, event `force-deleted`).
 */
class ForceDeleteFileEntry
{
    public function handle(User $actor, FileEntry $entry): void
    {
        if (! $entry->trashed()) {
            throw new InvalidArgumentException(__('files.errors.not_trashed'));
        }

        DB::transaction(function () use ($actor, $entry): void {
            $descendants = FileEntry::withTrashed()->whereIn('id', $entry->descendantIds())->get()
                ->sortByDesc(fn (FileEntry $item): int => count($item->ancestors()));

            foreach ($descendants as $descendant) {
                $descendant->forceDelete();
            }

            $name = $entry->name;
            $isFolder = $entry->isFolder();
            $entry->forceDelete();

            activity($isFolder ? 'folder' : 'file')->causedBy($actor)->event('force-deleted')
                ->withProperties(['name' => $name])->log('force-deleted');
        });
    }
}
