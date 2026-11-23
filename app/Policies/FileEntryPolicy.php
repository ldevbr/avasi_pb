<?php

namespace App\Policies;

use App\Models\FileEntry;
use App\Models\User;

class FileEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('files.view');
    }

    public function view(User $user, FileEntry $entry): bool
    {
        if (! $user->can('files.view')) {
            return false;
        }

        return ! $entry->trashed() || $user->can('files.restore');
    }

    public function create(User $user): bool
    {
        return $user->can('files.upload');
    }

    public function createFolder(User $user): bool
    {
        return $user->can('files.manage-folders');
    }

    public function update(User $user, FileEntry $entry): bool
    {
        return $user->can($entry->isFolder() ? 'files.manage-folders' : 'files.update');
    }

    public function delete(User $user, FileEntry $entry): bool
    {
        return $user->can('files.delete');
    }

    public function restore(User $user, FileEntry $entry): bool
    {
        return $user->can('files.restore');
    }

    public function forceDelete(User $user, FileEntry $entry): bool
    {
        return $user->can('files.force-delete');
    }
}
