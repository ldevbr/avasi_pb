<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Filament\Resources\Sites\SiteResource;
use App\Filament\Resources\Sites\Tables\SiteDomainsTable;
use App\Models\Site;
use BackedEnum;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;

/**
 * The site's "Domains" tab.
 */
class ManageSiteDomains extends ManageRelatedRecords
{
    protected static string $resource = SiteResource::class;

    protected static string $relationship = 'domains';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    public static function getNavigationLabel(): string
    {
        return __('domains.navigation');
    }

    public function getBreadcrumb(): string
    {
        return __('domains.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return __('domains.title', ['site' => $this->getOwnerRecord()->name]);
    }

    public function table(Table $table): Table
    {
        /** @var Site $site */
        $site = $this->getOwnerRecord();

        return SiteDomainsTable::configure($table, $site);
    }
}
