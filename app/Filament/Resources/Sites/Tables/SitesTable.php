<?php

namespace App\Filament\Resources\Sites\Tables;

use App\Enums\SiteStatus;
use App\Filament\Resources\Sites\Pages\EditSiteTheme;
use App\Filament\Resources\Sites\Pages\ManageSiteDomains;
use App\Filament\Resources\Sites\Pages\ManageSitePages;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Site;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SitesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('primaryDomain')->withCount('pages'))
            ->defaultSort('updated_at', 'desc')
            ->recordUrl(fn (Site $record): string => ManageSitePages::getUrl(['record' => $record]))
            ->columns([
                TextColumn::make('name')
                    ->label(fn (): string => __('sites.fields.name'))
                    ->description(fn (Site $record): string => $record->slug)
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('primaryDomain.hostname')
                    ->label(fn (): string => __('sites.fields.primary_domain'))
                    ->copyable(),
                TextColumn::make('pages_count')
                    ->label(fn (): string => __('sites.fields.pages'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('contexts.name')
                    ->label(fn (): string => __('sites.fields.contexts'))
                    ->badge()
                    ->color('gray')
                    ->placeholder('—'),
                TextColumn::make('status')
                    ->label(fn (): string => __('sites.fields.status'))
                    ->badge()
                    ->formatStateUsing(fn (SiteStatus $state): string => $state->label())
                    ->color(fn (SiteStatus $state): string => $state->color()),
                TextColumn::make('updated_at')
                    ->label(fn (): string => __('sites.fields.updated_at'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(fn (): string => __('sites.fields.status'))
                    ->options(fn (): array => collect(SiteStatus::cases())
                        ->mapWithKeys(fn (SiteStatus $status): array => [$status->value => $status->label()])
                        ->all()),
            ])
            ->recordActions([
                Action::make('open')
                    ->label(fn (): string => __('sites.actions.open'))
                    ->button()
                    ->outlined()
                    ->url(fn (Site $record): string => ManageSitePages::getUrl(['record' => $record])),
                ActionGroup::make([
                    Action::make('pages')
                        ->label(fn (): string => __('sites.actions.pages'))
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->url(fn (Site $record): string => ManageSitePages::getUrl(['record' => $record])),
                    Action::make('domains')
                        ->label(fn (): string => __('sites.actions.domains'))
                        ->icon(Heroicon::OutlinedLink)
                        ->url(fn (Site $record): string => ManageSiteDomains::getUrl(['record' => $record])),
                    Action::make('theme')
                        ->label(fn (): string => __('sites.actions.theme'))
                        ->icon(Heroicon::OutlinedSwatch)
                        ->url(fn (Site $record): string => EditSiteTheme::getUrl(['record' => $record])),
                    Action::make('viewLive')
                        ->label(fn (): string => __('sites.actions.view_live'))
                        ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                        ->visible(fn (Site $record): bool => ! $record->isArchived() && $record->primaryDomain?->isActive() === true)
                        ->url(fn (Site $record): ?string => $record->primaryDomain?->url(), shouldOpenInNewTab: true),
                    SiteResource::archiveAction(),
                    SiteResource::deleteAction(),
                ]),
            ]);
    }
}
