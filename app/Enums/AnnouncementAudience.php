<?php

namespace App\Enums;

enum AnnouncementAudience: string
{
    case All = 'all';
    case Roles = 'roles';
    case Users = 'users';

    public function label(): string
    {
        return __('announcements.audience.'.$this->value);
    }
}
