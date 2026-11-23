<?php

namespace App\Filament\Concerns;

use Filament\Actions\Action;
use Filament\Notifications\Notification;

/**
 * Shared by every delete Action that must check for related records before
 * removing one. Centralizing the "friendly notification + halt" pair keeps
 * every blocked deletion consistent and prevents a raw database error from
 * ever reaching the user.
 */
trait BlocksUnsafeDeletion
{
    protected static function haltWithNotification(Action $action, string $title, ?string $body = null): void
    {
        Notification::make()
            ->title($title)
            ->body($body)
            ->danger()
            ->send();

        $action->halt();
    }
}
