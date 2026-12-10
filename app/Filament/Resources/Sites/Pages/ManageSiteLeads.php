<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Filament\Resources\Leads\Tables\LeadsTable;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Lead;
use App\Models\Site;
use BackedEnum;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;

/**
 * The site's "Leads" tab.
 */
class ManageSiteLeads extends ManageRelatedRecords
{
    protected static string $resource = SiteResource::class;

    protected static string $relationship = 'leads';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    public static function getNavigationLabel(): string
    {
        return __('leads.navigation');
    }

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('viewAny', Lead::class) ?? false;
    }

    public function getBreadcrumb(): string
    {
        return __('leads.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getOwnerRecord()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('leads.subheading');
    }

    public function getTabs(): array
    {
        return LeadsTable::tabs();
    }

    public function table(Table $table): Table
    {
        /** @var Site $site */
        $site = $this->getOwnerRecord();

        return LeadsTable::configure($table, $site)->headerActions([LeadsTable::exportAction()]);
    }
}
