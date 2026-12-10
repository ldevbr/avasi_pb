<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Actions\UpdateSite;
use App\Filament\Resources\Contexts\ContextResource;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Site;
use BackedEnum;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

/**
 * The site's "Settings" tab.
 */
class EditSite extends EditRecord
{
    protected static string $resource = SiteResource::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    public static function getNavigationLabel(): string
    {
        return __('sites.navigation_settings');
    }

    protected function getHeaderActions(): array
    {
        return [
            ContextResource::linkContextsAction()->color('gray'),
            SiteResource::archiveAction(),
            SiteResource::deleteAction(),
        ];
    }

    /**
     * @param  Site  $record
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(UpdateSite::class)->handle($record, $data['name']);
    }
}
