<?php

namespace App\Enums;

/**
 * Pending: added, never checked. Verified: DNS points to the platform,
 * waiting for the provisioner. Active: served. Failing: the last DNS check
 * did not point to the platform. Only active domains are served.
 */
enum DomainStatus: string
{
    case Pending = 'pending';
    case Verified = 'verified';
    case Active = 'active';
    case Failing = 'failing';

    public function label(): string
    {
        return __('domains.statuses.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Verified => 'info',
            self::Active => 'success',
            self::Failing => 'danger',
        };
    }
}
