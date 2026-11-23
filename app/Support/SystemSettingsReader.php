<?php

namespace App\Support;

use App\Settings\SystemSettings;
use Illuminate\Contracts\Container\Container;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use PDOException;
use Spatie\LaravelSettings\Exceptions\MissingSettings;
use Throwable;

/**
 * The single way to read `SystemSettings`.
 *
 * Registered as a scoped binding, so values are read once per request (or
 * job) and changes apply on the next one without clearing caches. It never
 * throws: while the settings table is missing (fresh clone, console commands
 * before `migrate`) or a property has no stored value, every method returns
 * the default taken from `config/`.
 */
class SystemSettingsReader
{
    /**
     * Whether the settings could be loaded in this scope; null until the
     * first read.
     */
    private ?bool $available = null;

    public function __construct(private readonly Container $container) {}

    public function siteName(): string
    {
        return $this->string('site_name') ?? (string) config('app.name');
    }

    public function logoLightUrl(): ?string
    {
        return $this->publicUrl($this->string('logo_light_path'));
    }

    public function logoDarkUrl(): ?string
    {
        return $this->publicUrl($this->string('logo_dark_path'));
    }

    public function faviconUrl(): ?string
    {
        return $this->publicUrl($this->string('favicon_path'));
    }

    /**
     * Primary color as a six-digit hex string.
     */
    public function primaryColor(): string
    {
        $color = $this->string('primary_color');

        return $color !== null && preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1
            ? $color
            : SystemSettings::DEFAULT_PRIMARY_COLOR;
    }

    public function mailFromName(): string
    {
        return $this->string('mail_from_name') ?? (string) config('mail.from.name');
    }

    public function mailFromAddress(): string
    {
        return $this->string('mail_from_address') ?? (string) config('mail.from.address');
    }

    public function supportEmail(): ?string
    {
        return $this->string('support_email');
    }

    public function supportPhone(): ?string
    {
        return $this->string('support_phone');
    }

    public function emailFooter(): ?string
    {
        return $this->string('email_footer');
    }

    /**
     * Display timezone. Storage always stays in UTC (`app.timezone`).
     */
    public function timezone(): string
    {
        $timezone = $this->string('timezone');

        return $timezone !== null && in_array($timezone, timezone_identifiers_list(), true)
            ? $timezone
            : SystemSettings::DEFAULT_TIMEZONE;
    }

    public function locale(): string
    {
        $locale = $this->string('locale');

        return $locale !== null && in_array($locale, SystemSettings::LOCALES, true)
            ? $locale
            : (string) config('app.locale');
    }

    public function passwordResetEnabled(): bool
    {
        return $this->boolean('password_reset_enabled') ?? true;
    }

    public function maintenanceEnabled(): bool
    {
        return $this->boolean('maintenance_enabled') ?? false;
    }

    public function maintenanceMessage(): ?string
    {
        return $this->string('maintenance_message');
    }

    /**
     * Non-blank string value of a property, or null.
     */
    private function string(string $property): ?string
    {
        $value = $this->value($property);

        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    private function boolean(string $property): ?bool
    {
        $value = $this->value($property);

        return is_bool($value) ? $value : null;
    }

    private function value(string $property): mixed
    {
        $settings = $this->settings();

        return $settings?->{$property};
    }

    /**
     * The loaded settings object, or null when it cannot be loaded. The
     * outcome of the first load is remembered for the rest of the scope, so
     * a missing table costs a single failed query.
     */
    private function settings(): ?SystemSettings
    {
        if ($this->available === false) {
            return null;
        }

        try {
            $settings = $this->container->make(SystemSettings::class);

            if ($this->available === null) {
                $settings->toArray();
                $this->available = true;
            }

            return $settings;
        } catch (QueryException|PDOException|MissingSettings) {
            $this->available = false;
        } catch (Throwable $exception) {
            report($exception);

            $this->available = false;
        }

        return null;
    }

    private function publicUrl(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        try {
            return Storage::disk('s3-public')->url($path);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }
}
