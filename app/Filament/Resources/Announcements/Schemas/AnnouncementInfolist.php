<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Support\NotificationCatalog;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AnnouncementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('title')->label(fn (): string => __('announcements.fields.title')),
            TextEntry::make('sent_at')->label(fn (): string => __('announcements.fields.sent_at'))->dateTime(fn (): string => __('common.datetime_format')),
            TextEntry::make('sender.name')->label(fn (): string => __('announcements.fields.sender')),
            TextEntry::make('audience_type')->label(fn (): string => __('announcements.fields.audience'))
                ->formatStateUsing(fn ($state): string => $state->label()),
            TextEntry::make('channels')->label(fn (): string => __('announcements.fields.channels'))
                ->badge()
                ->formatStateUsing(fn (string $state): string => NotificationCatalog::channelLabel($state)),
            TextEntry::make('recipients_count')->label(fn (): string => __('announcements.fields.recipients')),
            TextEntry::make('body')->label(fn (): string => __('announcements.fields.body'))
                ->html()
                ->formatStateUsing(fn (string $state): string => Str::sanitizeHtml($state))
                ->columnSpanFull(),
        ]);
    }
}
