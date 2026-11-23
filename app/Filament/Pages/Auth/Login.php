<?php

namespace App\Filament\Pages\Auth;

use App\Support\SystemSettingsReader;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Validation\ValidationException;

/**
 * Panel login that honors the system settings: the "forgot password" link
 * only shows when password reset is enabled, and during maintenance only
 * users allowed to bypass it can sign in.
 */
class Login extends BaseLogin
{
    protected function getPasswordFormComponent(): Component
    {
        $component = parent::getPasswordFormComponent();

        if (! app(SystemSettingsReader::class)->passwordResetEnabled()) {
            $component->hint(null);
        }

        return $component;
    }

    protected function isUserAllowedToAccessPanel(Authenticatable $user): bool
    {
        $settings = app(SystemSettingsReader::class);

        if ($settings->maintenanceEnabled() && ! $user->can('system.access-during-maintenance')) {
            throw ValidationException::withMessages([
                'data.email' => trim(__('maintenance.blocked').' '.$settings->maintenanceMessage()),
            ]);
        }

        return parent::isUserAllowedToAccessPanel($user);
    }
}
