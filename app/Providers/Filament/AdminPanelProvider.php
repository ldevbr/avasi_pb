<?php

namespace App\Providers\Filament;

use App\Filament\Resources\Announcements\AnnouncementResource;
use App\Providers\Filament\Concerns\SharesPanelShell;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

/**
 * The platform-team panel at `/admin` on the panel host: users, roles and
 * permissions, audit log, files, system settings, announcements (sending)
 * and the review of generated components. Only staff reach it (see
 * User::canAccessPanel).
 */
class AdminPanelProvider extends PanelProvider
{
    use SharesPanelShell;

    public function panel(Panel $panel): Panel
    {
        return $this->shell($panel->id('admin')->path('admin'))
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            // Shared with the customer panel, where recipients read them.
            ->resources([
                AnnouncementResource::class,
            ])
            ->pages([
                Dashboard::class,
            ])
            ->navigationGroups([
                'components' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.components')),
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
            ]);
    }
}
