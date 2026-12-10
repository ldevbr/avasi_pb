<?php

namespace App\Enums;

/**
 * Accepted: saved and sent to integrations. AcceptedWithoutIntegrations: a
 * rule said not to integrate. Blocked: a rule (or the duplicate check)
 * refused it; kept with the reason, never integrated. IntegrationFailed:
 * the webhook kept failing; becomes Accepted after a successful resend.
 */
enum LeadStatus: string
{
    case Accepted = 'accepted';
    case AcceptedWithoutIntegrations = 'accepted_without_integrations';
    case Blocked = 'blocked';
    case IntegrationFailed = 'integration_failed';

    public function label(): string
    {
        return __('leads.statuses.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Accepted => 'success',
            self::AcceptedWithoutIntegrations => 'info',
            self::Blocked => 'danger',
            self::IntegrationFailed => 'warning',
        };
    }

    /**
     * Whether a lead in this state counts as a conversion.
     */
    public function converts(): bool
    {
        return $this !== self::Blocked;
    }
}
