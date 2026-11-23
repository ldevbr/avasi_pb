<?php

use App\Settings\SystemSettings;
use Spatie\LaravelSettings\Migrations\SettingsBlueprint;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    /**
     * Seed the system settings from the environment (`APP_NAME`,
     * `MAIL_FROM_*`) and the kit's default theme.
     */
    public function up(): void
    {
        $this->migrator->inGroup(SystemSettings::group(), function (SettingsBlueprint $blueprint): void {
            $blueprint->add('site_name', (string) config('app.name'));
            $blueprint->add('logo_light_path', null);
            $blueprint->add('logo_dark_path', null);
            $blueprint->add('favicon_path', null);
            $blueprint->add('primary_color', SystemSettings::DEFAULT_PRIMARY_COLOR);
            $blueprint->add('mail_from_name', (string) config('mail.from.name'));
            $blueprint->add('mail_from_address', (string) config('mail.from.address'));
            $blueprint->add('support_email', null);
            $blueprint->add('support_phone', null);
            $blueprint->add('email_footer', null);
            $blueprint->add('timezone', SystemSettings::DEFAULT_TIMEZONE);
            $blueprint->add('locale', 'pt_BR');
            $blueprint->add('password_reset_enabled', true);
            $blueprint->add('maintenance_enabled', false);
            $blueprint->add('maintenance_message', null);
        });
    }
};
