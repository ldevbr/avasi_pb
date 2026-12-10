<?php

namespace App\Enums;

enum SiteStatus: string
{
    case Active = 'active';
    case Archived = 'archived';

    public function label(): string
    {
        return __('sites.statuses.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Archived => 'gray',
        };
    }
}
