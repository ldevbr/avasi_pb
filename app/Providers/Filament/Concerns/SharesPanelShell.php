<?php

namespace App\Providers\Filament\Concerns;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Http\Middleware\ApplySystemSettings;
use App\Http\Middleware\BlockDisabledPasswordReset;
use App\Http\Middleware\EnforceMaintenanceMode;
use App\Support\PlatformHosts;
use App\Support\SystemSettingsReader;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Tables\View\TablesRenderHook;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * What the customer panel (`painel`) and the platform-team panel (`admin`)
 * share: host, theme, branding from the system settings, login with MFA,
 * profile, notifications, maintenance notices and the middleware stack.
 */
trait SharesPanelShell
{
    protected function shell(Panel $panel): Panel
    {
        return $panel
            ->domain(PlatformHosts::panelHost())
            ->viteTheme('resources/css/filament/painel/theme.css')
            ->brandName(fn (): string => app(SystemSettingsReader::class)->siteName())
            ->brandLogo(fn (): ?string => app(SystemSettingsReader::class)->logoLightUrl())
            ->darkModeBrandLogo(fn (): ?string => app(SystemSettingsReader::class)->logoDarkUrl())
            ->favicon(fn (): ?string => app(SystemSettingsReader::class)->faviconUrl())
            ->colors(fn (): array => ['primary' => Color::hex(app(SystemSettingsReader::class)->primaryColor())])
            ->login(Login::class)
            ->passwordReset()
            ->profile(EditProfile::class)
            ->multiFactorAuthentication([AppAuthentication::make()->recoverable()])
            ->widgets([
                AccountWidget::class,
            ])
            ->renderHook(
                TablesRenderHook::TOOLBAR_AFTER,
                fn (): string => view('filament.partials.table-scroll-bar')->render(),
            )
            ->renderHook(
                PanelsRenderHook::SCRIPTS_AFTER,
                fn (): string => Blade::render("@vite('resources/js/filament/painel/table-scroll-sync.js')"),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_PROFILE_AFTER,
                fn (): string => view('filament.partials.push-notifications')->render(),
            )
            ->renderHook(
                PanelsRenderHook::SCRIPTS_AFTER,
                fn (): string => Blade::render("@vite('resources/js/filament/painel/push-notifications.js')"),
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                function (): string {
                    $settings = app(SystemSettingsReader::class);

                    return view('filament.partials.maintenance-banner', [
                        'show' => $settings->maintenanceEnabled() && auth()->check(),
                        'message' => $settings->maintenanceMessage(),
                    ])->render();
                },
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                function (): string {
                    $settings = app(SystemSettingsReader::class);

                    if (! $settings->maintenanceEnabled()) {
                        return '';
                    }

                    return '<p class="text-center text-sm text-warning-600 dark:text-warning-400" role="alert">'
                        .e(__('maintenance.notice').' '.$settings->maintenanceMessage()).'</p>';
                },
            )
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->sidebarFullyCollapsibleOnDesktop()
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ApplySystemSettings::class,
            ])
            ->middleware([BlockDisabledPasswordReset::class], isPersistent: true)
            ->middleware([
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnforceMaintenanceMode::class,
            ], isPersistent: true)
            ->maxContentWidth(Width::Full);
    }
}
