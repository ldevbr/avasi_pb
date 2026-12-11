<?php

namespace App\Filament\Resources\Announcements;

use App\Filament\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Resources\Announcements\Pages\ListAnnouncements;
use App\Filament\Resources\Announcements\Pages\ViewAnnouncement;
use App\Filament\Resources\Announcements\Schemas\AnnouncementForm;
use App\Filament\Resources\Announcements\Schemas\AnnouncementInfolist;
use App\Filament\Resources\Announcements\Tables\AnnouncementsTable;
use App\Models\Announcement;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    /**
     * Sending happens in the admin panel; the customer panel only reads the
     * announcements a user received.
     */
    public static function canCreate(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'admin' && parent::canCreate();
    }

    protected static ?string $slug = 'comunicados';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    public static function getNavigationGroup(): ?string
    {
        return 'announcements';
    }

    public static function getModelLabel(): string
    {
        return __('announcements.resource.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('announcements.resource.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('announcements.resource.navigation');
    }

    public static function form(Schema $schema): Schema
    {
        return AnnouncementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AnnouncementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnnouncementsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'view' => ViewAnnouncement::route('/{record}'),
        ];
    }
}
