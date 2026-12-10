<?php

namespace App\Notifications;

class LeadReceived extends LeadNotification
{
    public static function type(): string
    {
        return 'lead.received';
    }

    protected function textKey(): string
    {
        return 'received';
    }

    protected function iconColor(): string
    {
        return 'success';
    }
}
