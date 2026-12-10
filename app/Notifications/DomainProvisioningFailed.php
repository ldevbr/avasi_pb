<?php

namespace App\Notifications;

/**
 * A verified custom domain did not get its certificate in time.
 */
class DomainProvisioningFailed extends DomainNotification
{
    public static function type(): string
    {
        return 'domain.provisioning_failed';
    }

    protected function textKey(): string
    {
        return 'provisioning_failed';
    }

    protected function icon(): string
    {
        return 'heroicon-o-lock-open';
    }

    protected function iconColor(): string
    {
        return 'danger';
    }
}
