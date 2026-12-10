<?php

namespace App\Notifications;

class LeadIntegrationFailed extends LeadNotification
{
    public static function type(): string
    {
        return 'lead.integration_failed';
    }

    protected function textKey(): string
    {
        return 'integration_failed';
    }

    protected function iconColor(): string
    {
        return 'danger';
    }
}
