<?php

namespace App\Filament\Resources\Announcements\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Users with `announcements.view` see every announcement; everyone else
 * only the ones addressed to them. The scoping lives here, not in the
 * resource query, so a direct link to a foreign announcement answers 403.
 */
class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query): Builder {
                $user = auth()->user();

                return $user !== null && $user->can('announcements.view')
                    ? $query
                    : $query->whereHas('recipients', fn (Builder $recipients) => $recipients->where('user_id', $user?->getKey()));
            })
            ->defaultSort('sent_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label(fn (): string => __('announcements.fields.title'))
                    ->searchable(),
                TextColumn::make('audience_type')
                    ->label(fn (): string => __('announcements.fields.audience'))
                    ->formatStateUsing(fn ($state): string => $state->label())
                    ->badge(),
                TextColumn::make('recipients_count')
                    ->label(fn (): string => __('announcements.fields.recipients'))
                    ->numeric(),
                TextColumn::make('sender.name')
                    ->label(fn (): string => __('announcements.fields.sender')),
                TextColumn::make('sent_at')
                    ->label(fn (): string => __('announcements.fields.sent_at'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->label(fn (): string => __('announcements.resource.actions.view')),
            ]);
    }
}
