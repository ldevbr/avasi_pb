<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Actions\CreateSite as CreateSiteAction;
use App\Filament\Resources\Sites\SiteResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateSite extends CreateRecord
{
    protected static string $resource = SiteResource::class;

    protected static bool $canCreateAnother = false;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(CreateSiteAction::class)->handle($data['name']);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return __('sites.notifications.created');
    }

    /**
     * Straight to the pages tab: the next step is creating the first page.
     */
    protected function getRedirectUrl(): string
    {
        return ManageSitePages::getUrl(['record' => $this->getRecord()]);
    }
}
