<?php

namespace App\Notifications;

use App\Models\User;
use App\Notifications\Channels\WebPushChannel;
use App\Notifications\Concerns\DeliversWebPush;
use App\Support\NotificationCatalog;
use App\Support\SystemSettingsReader;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Base of every notification of the kit. Declare the catalog type, implement
 * `toDatabase()` (and `toMail()` when mail is allowed, starting from
 * `newMailMessage()`); the channels are resolved from the catalog and the
 * recipient's preferences.
 */
abstract class AppNotification extends Notification implements ShouldQueue
{
    use DeliversWebPush, Queueable;

    /**
     * Key of this notification in NotificationCatalog::types().
     */
    abstract public static function type(): string;

    /**
     * Channels this notification can use at all; the user's preferences can
     * only narrow them.
     *
     * @return list<string>
     */
    public function allowedChannels(): array
    {
        return NotificationCatalog::CHANNELS;
    }

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        $enabled = $notifiable instanceof User
            ? $notifiable->notificationChannelsFor(static::type())
            : [];

        return collect($enabled)
            ->intersect($this->allowedChannels())
            ->map(fn (string $channel): string => $channel === 'webpush' ? WebPushChannel::class : $channel)
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public function viaQueues(): array
    {
        return [
            'database' => 'notifications',
            WebPushChannel::class => 'notifications',
            'mail' => 'mail',
        ];
    }

    /**
     * Mail message with the configured sender. Subclasses must start from it.
     */
    protected function newMailMessage(): MailMessage
    {
        $settings = app(SystemSettingsReader::class);

        return (new MailMessage)->from($settings->mailFromAddress(), $settings->mailFromName());
    }

    protected function webPushTag(): string
    {
        return str_replace('.', '-', static::type());
    }

    protected function webPushEntityId(): ?int
    {
        return null;
    }
}
