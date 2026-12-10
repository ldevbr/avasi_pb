<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Filament\Resources\Sites\SiteResource;
use App\Filament\Resources\Sites\Tables\SiteMenusTable;
use App\Models\Site;
use BackedEnum;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;

/**
 * The site's "Menus" tab.
 */
class ManageSiteMenus extends ManageRelatedRecords
{
    protected static string $resource = SiteResource::class;

    protected static string $relationship = 'menus';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3;

    public static function getNavigationLabel(): string
    {
        return __('menus.navigation');
    }

    public function getBreadcrumb(): string
    {
        return __('menus.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getOwnerRecord()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('menus.subheading');
    }

    public function table(Table $table): Table
    {
        /** @var Site $site */
        $site = $this->getOwnerRecord();

        return SiteMenusTable::configure($table, $site);
    }
}
