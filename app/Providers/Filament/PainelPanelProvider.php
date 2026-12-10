<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Http\Middleware\ApplySystemSettings;
use App\Http\Middleware\BlockDisabledPasswordReset;
use App\Http\Middleware\EnforceMaintenanceMode;
use App\Support\CurrentAccount;
use App\Support\PlatformHosts;
use App\Support\SystemSettingsReader;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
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

class PainelPanelProvider extends PanelProvider
{
    /**
     * Configure the admin panel.
     *
     * Locale-dependent strings and system settings must stay inside
     * closures: the panel is built once at boot, before the request locale
     * and settings are applied by `ApplySystemSettings`.
     */
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('painel')
            ->domain(PlatformHosts::panelHost())
            ->path('painel')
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
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->navigationGroups([
                'library' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.library')),
                'files' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.files')),
                'announcements' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.announcements')),
                'access' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.access')),
                'settings' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.settings')),
            ])
            ->navigationItems([
                NavigationItem::make()
                    ->label(fn (): string => __('navigation.items.horizon'))
                    ->group('settings')
                    ->sort(2)
                    ->icon('heroicon-o-queue-list')
                    ->url('/horizon', shouldOpenInNewTab: true)
                    ->visible(fn (): bool => (bool) auth()->user()?->can('system.horizon')),
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
                PanelsRenderHook::HEAD_END,
                fn (): string => view('filament.partials.web-app-head')->render(),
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
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn (): string => view('filament.partials.current-account', [
                    'account' => app(CurrentAccount::class)->get(),
                ])->render(),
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
