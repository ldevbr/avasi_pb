<?php

namespace App\Providers\Filament;

use App\Providers\Filament\Concerns\SharesPanelShell;
use App\Support\CurrentAccount;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;

/**
 * The customer panel: sites, pages, library, contexts, leads. Platform-team
 * tools (users, roles, system, files, component review) live in `admin`.
 */
class PainelPanelProvider extends PanelProvider
{
    use SharesPanelShell;

    public function panel(Panel $panel): Panel
    {
        return $this->shell($panel->id('painel')->path('painel'))
            ->default()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->navigationGroups([
                'library' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.library')),
                'announcements' => NavigationGroup::make()->label(fn (): string => __('navigation.groups.announcements')),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => view('filament.partials.web-app-head')->render(),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn (): string => view('filament.partials.current-account', [
                    'account' => app(CurrentAccount::class)->get(),
                ])->render(),
            );
    }
}
