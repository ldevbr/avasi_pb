<?php

namespace App\Filament\Resources\Sites;

use App\Actions\ArchiveSite;
use App\Actions\DeleteSite;
use App\Filament\Resources\Sites\Pages\CreateSite;
use App\Filament\Resources\Sites\Pages\EditSite;
use App\Filament\Resources\Sites\Pages\EditSiteForm;
use App\Filament\Resources\Sites\Pages\EditSiteTheme;
use App\Filament\Resources\Sites\Pages\ListSites;
use App\Filament\Resources\Sites\Pages\ManageSiteDomains;
use App\Filament\Resources\Sites\Pages\ManageSiteForms;
use App\Filament\Resources\Sites\Pages\ManageSiteLeads;
use App\Filament\Resources\Sites\Pages\ManageSiteMenus;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Filament\Resources\Sites\Schemas\SiteForm;
use App\Filament\Resources\Sites\Tables\SitesTable;
use App\Models\Site;
use App\Support\CurrentAccount;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/**
 * Customer sites of the current account. Only users working in an account
 * reach it: the global scope would show nothing to anyone else.
 */
class SiteResource extends Resource
{
    protected static ?string $model = Site::class;

    protected static ?string $slug = 'sites';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function canAccess(): bool
    {
        return app(CurrentAccount::class)->get() !== null && parent::canAccess();
    }

    public static function getModelLabel(): string
    {
        return __('sites.resource.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('sites.resource.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('sites.resource.navigation');
    }

    public static function form(Schema $schema): Schema
    {
        return SiteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SitesTable::configure($table);
    }

    /**
     * Tabs inside a site.
     */
    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ManageSitePages::class,
            ManageSiteDomains::class,
            ManageSiteMenus::class,
            ManageSiteForms::class,
            EditSiteTheme::class,
            ManageSiteLeads::class,
            EditSite::class,
        ]);
    }

    /**
     * Archive action shared by the table and the edit page.
     */
    public static function archiveAction(): Action
    {
        return Action::make('archive')
            ->label(fn (): string => __('sites.actions.archive'))
            ->icon(Heroicon::OutlinedArchiveBox)
            ->color('gray')
            ->authorize('update')
            ->visible(fn (Site $record): bool => ! $record->isArchived())
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('sites.actions.archive_heading'))
            ->modalDescription(fn (): string => __('sites.actions.archive_description'))
            ->action(function (Site $record): void {
                app(ArchiveSite::class)->handle($record);

                Notification::make()->title(__('sites.notifications.archived'))->success()->send();
            });
    }

    /**
     * Delete action shared by the table and the edit page.
     */
    public static function deleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->label(fn (): string => __('sites.actions.delete'))
            ->modalHeading(fn (): string => __('sites.actions.delete_heading'))
            ->modalDescription(fn (): string => __('sites.actions.delete_description'))
            ->successNotificationTitle(fn (): string => __('sites.notifications.deleted'))
            ->using(function (Site $record): bool {
                app(DeleteSite::class)->handle($record);

                return true;
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSites::route('/'),
            'create' => CreateSite::route('/create'),
            'edit' => EditSite::route('/{record}/edit'),
            'pages' => ManageSitePages::route('/{record}/paginas'),
            'domains' => ManageSiteDomains::route('/{record}/dominios'),
            'theme' => EditSiteTheme::route('/{record}/tema'),
            'menus' => ManageSiteMenus::route('/{record}/menus'),
            'forms' => ManageSiteForms::route('/{record}/formularios'),
            'form' => EditSiteForm::route('/{record}/formularios/{form}'),
            'leads' => ManageSiteLeads::route('/{record}/leads'),
        ];
    }
}
