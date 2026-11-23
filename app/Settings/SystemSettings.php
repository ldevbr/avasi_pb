<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * System-wide settings edited on Configurações → Sistema.
 *
 * Read them through `App\Support\SystemSettingsReader`, which falls back to
 * the `config/` defaults when the settings table is not available yet.
 * Initial values come from `database/settings/`.
 */
class SystemSettings extends Settings
{
    /**
     * Locales the kit ships complete translations for.
     *
     * @var list<string>
     */
    public const array LOCALES = ['pt_BR', 'en', 'es'];

    public const string DEFAULT_PRIMARY_COLOR = '#2563eb';

    public const string DEFAULT_TIMEZONE = 'America/Sao_Paulo';

    /**
     * Properties holding paths on the `s3-public` disk.
     *
     * @var list<string>
     */
    public const array FILE_PROPERTIES = ['logo_light_path', 'logo_dark_path', 'favicon_path'];

    public string $site_name;

    public ?string $logo_light_path;

    public ?string $logo_dark_path;

    public ?string $favicon_path;

    public string $primary_color;

    public string $mail_from_name;

    public string $mail_from_address;

    public ?string $support_email;

    public ?string $support_phone;

    public ?string $email_footer;

    public string $timezone;

    public string $locale;

    public bool $password_reset_enabled;

    public bool $maintenance_enabled;

    public ?string $maintenance_message;

    public static function group(): string
    {
        return 'system';
    }
}
