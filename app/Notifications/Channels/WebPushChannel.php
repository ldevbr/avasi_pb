<?php

namespace App\Notifications\Channels;

use App\Jobs\SendWebPushNotification;
use App\Models\User;
use Illuminate\Notifications\Notification;

/**
 * Laravel Notification channel for Web Push
 * "Notificações Push"). Never sends inline: one SendWebPushNotification per
 * opted-in device of the recipient is delivered right after the response
 * (SendWebPushNotification::deliverAfterResponse(), no queue worker needed),
 * so a slow or failing push service never delays — nor breaks — the domain
 * action or the database notification.
 */
class WebPushChannel
{
    public static function isConfigured(): bool
    {
        return filled(config('services.webpush.public_key')) && filled(config('services.webpush.private_key'));
    }

    public static function shouldDeliverTo(object $notifiable): bool
    {
        return self::isConfigured()
            && $notifiable instanceof User
            && $notifiable->is_active
            && $notifiable->pushSubscriptions()->exists();
    }

    public function send(object $notifiable, Notification $notification): void
    {
        if (! self::shouldDeliverTo($notifiable) || ! method_exists($notification, 'toWebPush')) {
            return;
        }

        // Push is an extra channel: whatever happens here must never stop the
        // remaining recipients' database notifications.
        rescue(function () use ($notifiable, $notification): void {
            $payload = $notification->toWebPush($notifiable)->toArray();

            foreach ($notifiable->pushSubscriptions()->pluck('id') as $subscriptionId) {
                SendWebPushNotification::deliverAfterResponse($subscriptionId, $payload);
            }
        }, report: true);
    }
}
