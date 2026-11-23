<?php

namespace App\Support;

/**
 * Single source of the notification types the kit can send: their label,
 * description, available channels and default channels. A new notification
 * type is declared here, then implemented by extending AppNotification.
 */
final class NotificationCatalog
{
    public const array CHANNELS = ['database', 'webpush', 'mail'];

    /**
     * @return array<string, array{label: string, description: string, channels: list<string>, defaults: list<string>}>
     */
    public static function types(): array
    {
        return [
            'announcement' => [
                'label' => __('notifications.types.announcement.label'),
                'description' => __('notifications.types.announcement.description'),
                'channels' => self::CHANNELS,
                'defaults' => self::CHANNELS,
            ],
            'system.test' => [
                'label' => __('notifications.types.system_test.label'),
                'description' => __('notifications.types.system_test.description'),
                'channels' => self::CHANNELS,
                'defaults' => self::CHANNELS,
            ],
        ];
    }

    /**
     * Translated name of a channel.
     */
    public static function channelLabel(string $channel): string
    {
        return __('notifications.channels.'.$channel);
    }
}
