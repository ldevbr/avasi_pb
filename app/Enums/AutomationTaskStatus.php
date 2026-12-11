<?php

namespace App\Enums;

/**
 * Pending: recorded, not yet accepted by the automation service. Sent: the
 * service queued it. Completed/Failed: the service answered (or it expired).
 */
enum AutomationTaskStatus: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Completed = 'completed';
    case Failed = 'failed';

    public function isFinal(): bool
    {
        return $this === self::Completed || $this === self::Failed;
    }
}
