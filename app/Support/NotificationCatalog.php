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
            'domain.verified' => [
                'label' => __('notifications.types.domain_verified.label'),
                'description' => __('notifications.types.domain_verified.description'),
                'channels' => self::CHANNELS,
                'defaults' => self::CHANNELS,
            ],
            'domain.failing' => [
                'label' => __('notifications.types.domain_failing.label'),
                'description' => __('notifications.types.domain_failing.description'),
                'channels' => self::CHANNELS,
                'defaults' => self::CHANNELS,
            ],
            'domain.provisioning_failed' => [
                'label' => __('notifications.types.domain_provisioning_failed.label'),
                'description' => __('notifications.types.domain_provisioning_failed.description'),
                'channels' => self::CHANNELS,
                'defaults' => self::CHANNELS,
            ],
            'lead.received' => [
                'label' => __('notifications.types.lead_received.label'),
                'description' => __('notifications.types.lead_received.description'),
                'channels' => self::CHANNELS,
                'defaults' => ['database'],
            ],
            'lead.integration_failed' => [
                'label' => __('notifications.types.lead_integration_failed.label'),
                'description' => __('notifications.types.lead_integration_failed.description'),
                'channels' => self::CHANNELS,
                'defaults' => self::CHANNELS,
            ],
            'creatives.search_completed' => [
                'label' => __('notifications.types.creatives_search_completed.label'),
                'description' => __('notifications.types.creatives_search_completed.description'),
                'channels' => self::CHANNELS,
                'defaults' => ['database'],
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
