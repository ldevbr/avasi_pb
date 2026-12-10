<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Enums\PageVersionStatus;
use App\Filament\Resources\Sites\SiteResource;
use App\Filament\Resources\Sites\Tables\SitePagesTable;
use App\Models\Site;
use BackedEnum;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

/**
 * The site's "Pages and variants" tab: every address of the site.
 */
class ManageSitePages extends ManageRelatedRecords
{
    protected static string $resource = SiteResource::class;

    protected static string $relationship = 'pages';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function getNavigationLabel(): string
    {
        return __('pages.navigation');
    }

    public function getBreadcrumb(): string
    {
        return __('pages.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getOwnerRecord()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('pages.subheading');
    }

    public function table(Table $table): Table
    {
        /** @var Site $site */
        $site = $this->getOwnerRecord();

        return SitePagesTable::configure($table, $site);
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $published = fn (Builder $query): Builder => $query->whereHas('versions', fn (Builder $versions) => $versions->where('page_versions.status', PageVersionStatus::Published));
        $draft = fn (Builder $query): Builder => $query->whereHas('versions', fn (Builder $versions) => $versions->where('page_versions.status', PageVersionStatus::Draft));

        return [
            'all' => Tab::make(__('pages.tabs.all')),
            'published' => Tab::make(__('pages.tabs.published'))->modifyQueryUsing($published),
            'changes' => Tab::make(__('pages.tabs.changes'))->modifyQueryUsing(fn (Builder $query): Builder => $draft($published($query))),
            'draft' => Tab::make(__('pages.tabs.draft'))->modifyQueryUsing(fn (Builder $query): Builder => $query->whereDoesntHave(
                'versions',
                fn (Builder $versions) => $versions->where('page_versions.status', PageVersionStatus::Published),
            )),
        ];
    }
}
