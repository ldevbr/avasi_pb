<?php

namespace App\Notifications;

use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Diagnostic (`notifications:test`): goes through the same channels as the
 * real notifications, proving the whole delivery path for one user.
 */
class TestNotification extends AppNotification
{
    public function __construct(public readonly string $sentAt) {}

    public static function type(): string
    {
        return 'system.test';
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            ...FilamentNotification::make()
                ->title(__('notifications.test.title'))
                ->body(__('notifications.test.body', ['sent_at' => $this->sentAt]))
                ->icon('heroicon-o-bell-alert')
                ->iconColor('info')
                ->actions([
                    Action::make('open')->label(__('notifications.test.open'))->url('/painel')->markAsRead(),
                ])
                ->getDatabaseMessage(),
            'event' => 'test_notification',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return $this->newMailMessage()
            ->subject(__('notifications.test.title'))
            ->line(__('notifications.test.body', ['sent_at' => $this->sentAt]))
            ->action(__('notifications.test.open'), url('/painel'));
    }
}
