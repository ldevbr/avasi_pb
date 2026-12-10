<?php

namespace App\Notifications;

/**
 * A custom domain now points to the platform.
 */
class DomainVerified extends DomainNotification
{
    public static function type(): string
    {
        return 'domain.verified';
    }

    protected function textKey(): string
    {
        return 'verified';
    }

    protected function icon(): string
    {
        return 'heroicon-o-check-badge';
    }

    protected function iconColor(): string
    {
        return 'success';
    }
}
