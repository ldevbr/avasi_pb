<?php

namespace App\Notifications;

/**
 * A custom domain does not point to the platform (never did, or stopped).
 */
class DomainFailing extends DomainNotification
{
    public static function type(): string
    {
        return 'domain.failing';
    }

    protected function textKey(): string
    {
        return 'failing';
    }

    protected function icon(): string
    {
        return 'heroicon-o-exclamation-triangle';
    }

    protected function iconColor(): string
    {
        return 'danger';
    }
}
