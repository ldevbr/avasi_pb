<?php

namespace App\Filament\Resources\Announcements\Pages;

use App\Actions\SendAnnouncement;
use App\Enums\AnnouncementAudience;
use App\Filament\Resources\Announcements\AnnouncementResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateAnnouncement extends CreateRecord
{
    protected static string $resource = AnnouncementResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(SendAnnouncement::class)->handle(
            auth()->user(),
            $data['title'],
            $data['body'],
            AnnouncementAudience::from($data['audience_type']),
            $data['audience_ids'] ?? [],
            $data['channels'],
        );
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
