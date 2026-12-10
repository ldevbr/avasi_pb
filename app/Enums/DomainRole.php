<?php

namespace App\Enums;

/**
 * Primary: the site's main address (one per site). Alias: serves the same
 * site. Redirect: answers with a 301 to the primary domain.
 */
enum DomainRole: string
{
    case Primary = 'primary';
    case Alias = 'alias';
    case Redirect = 'redirect';

    public function label(): string
    {
        return __('domains.roles.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Primary => 'primary',
            self::Alias => 'gray',
            self::Redirect => 'info',
        };
    }
}
