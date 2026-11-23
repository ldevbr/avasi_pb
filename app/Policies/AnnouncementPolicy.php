<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->can('announcements.view')
            || $announcement->recipients()->where('user_id', $user->getKey())->exists();
    }

    public function create(User $user): bool
    {
        return $user->can('announcements.send');
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return false;
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return false;
    }
}
