<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Actions\AcceptLead;
use App\Actions\ExportLeads;
use App\Actions\ResendLeadIntegration;
use App\Actions\TagLeads;
use App\Enums\LeadStatus;
use App\Models\Form;
use App\Models\Lead;
use App\Models\Site;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Leads list shared by the global Leads screen and the site's Leads tab.
 */
class LeadsTable
{
    public static function configure(Table $table, ?Site $site = null): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['site', 'form', 'page', 'variant']))
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading(fn (): string => __('leads.empty.heading'))
            ->emptyStateDescription(fn (): string => __('leads.empty.description'))
            ->columns([
                TextColumn::make('created_at')
                    ->label(fn (): string => __('leads.fields.received_at'))
                    ->since()
                    ->dateTimeTooltip(fn (): string => __('common.datetime_format'))
                    ->sortable(),
                TextColumn::make('lead')
                    ->label(fn (): string => __('leads.fields.lead'))
                    ->state(fn (Lead $record): string => $record->displayName() ?? $record->email() ?? '#'.$record->id)
                    ->description(fn (Lead $record): ?string => $record->displayName() !== null ? $record->email() : null)
                    ->weight('semibold')
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where('data', 'like', '%'.addcslashes($search, '%_\\').'%')),
                TextColumn::make('origin')
                    ->label(fn (): string => __('leads.fields.origin'))
                    ->state(fn (Lead $record): string => ($record->page?->publicPath() ?? '—').($record->variant ? ' · '.$record->variant->key : ''))
                    ->description(fn (Lead $record): string => collect([$site === null ? $record->site?->name : null, $record->form?->name, $record->utm['utm_source'] ?? null])->filter()->implode(' · ')),
                TextColumn::make('status')
                    ->label(fn (): string => __('leads.fields.status'))
                    ->badge()
                    ->formatStateUsing(fn (LeadStatus $state): string => $state->label())
                    ->color(fn (LeadStatus $state): string => $state->color()),
                TextColumn::make('tags')->label(fn (): string => __('leads.fields.tags'))->badge()->color('gray'),
            ])
            ->filters([
                SelectFilter::make('site_id')
                    ->label(fn (): string => __('leads.fields.site'))
                    ->options(fn (): array => Site::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->visible($site === null),
                SelectFilter::make('form_id')
                    ->label(fn (): string => __('leads.fields.form'))
                    ->options(fn (): array => Form::query()->when($site !== null, fn (Builder $query) => $query->where('site_id', $site->id))->orderBy('name')->pluck('name', 'id')->all()),
                Filter::make('period')
                    ->schema([
                        DatePicker::make('from')->label(fn (): string => __('leads.filters.from')),
                        DatePicker::make('until')->label(fn (): string => __('leads.filters.until')),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date))),
            ])
            ->recordActions([
                Action::make('view')
                    ->label(fn (): string => __('leads.actions.view'))
                    ->button()
                    ->outlined()
                    ->slideOver()
                    ->modalHeading(fn (Lead $record): string => $record->displayName() ?? $record->email() ?? '#'.$record->id)
                    ->modalDescription(fn (Lead $record): string => __('leads.received_at', ['at' => $record->created_at->translatedFormat(__('common.datetime_format'))]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(fn (): string => __('editor.actions.close'))
                    ->modalContent(fn (Lead $record) => view('filament.leads.detail', ['lead' => $record->load('deliveries')])),
                ActionGroup::make([
                    Action::make('accept')
                        ->label(fn (): string => __('leads.actions.accept'))
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->authorize('update')
                        ->visible(fn (Lead $record): bool => $record->status === LeadStatus::Blocked)
                        ->requiresConfirmation()
                        ->modalDescription(fn (): string => __('leads.actions.accept_description'))
                        ->action(function (Lead $record): void {
                            app(AcceptLead::class)->handle($record);

                            Notification::make()->title(__('leads.notifications.accepted'))->success()->send();
                        }),
                    Action::make('resend')
                        ->label(fn (): string => __('leads.actions.resend'))
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->authorize('update')
                        ->visible(fn (Lead $record): bool => $record->status !== LeadStatus::Blocked && filled($record->form?->resolvedSettings()['webhook_url']))
                        ->action(function (Lead $record): void {
                            app(ResendLeadIntegration::class)->handle($record);

                            Notification::make()->title(__('leads.notifications.resent'))->success()->send();
                        }),
                    Action::make('tag')
                        ->label(fn (): string => __('leads.actions.tag'))
                        ->icon(Heroicon::OutlinedTag)
                        ->authorize('update')
                        ->schema([TextInput::make('tag')->label(fn (): string => __('leads.fields.tag'))->required()->maxLength(40)])
                        ->action(fn (array $data, Lead $record) => app(TagLeads::class)->handle(new Collection([$record]), $data['tag'])),
                    Action::make('delete')
                        ->label(fn (): string => __('leads.actions.delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->authorize('delete')
                        ->requiresConfirmation()
                        ->modalHeading(fn (): string => __('leads.actions.delete_heading'))
                        ->modalDescription(fn (): string => __('leads.actions.delete_description'))
                        ->action(function (Lead $record): void {
                            $record->delete();

                            Notification::make()->title(__('leads.notifications.deleted'))->success()->send();
                        }),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('resendSelected')
                        ->label(fn (): string => __('leads.actions.resend'))
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->authorize(fn (): bool => Auth::user()?->can('leads.update') ?? false)
                        ->action(function (Collection $records): void {
                            $queued = $records->filter(fn (Lead $lead): bool => app(ResendLeadIntegration::class)->handle($lead))->count();

                            Notification::make()->title(trans_choice('leads.notifications.resent_count', $queued, ['count' => $queued]))->success()->send();
                        }),
                    BulkAction::make('tagSelected')
                        ->label(fn (): string => __('leads.actions.tag'))
                        ->icon(Heroicon::OutlinedTag)
                        ->authorize(fn (): bool => Auth::user()?->can('leads.update') ?? false)
                        ->schema([TextInput::make('tag')->label(fn (): string => __('leads.fields.tag'))->required()->maxLength(40)])
                        ->action(fn (array $data, Collection $records) => app(TagLeads::class)->handle($records, $data['tag'])),
                    BulkAction::make('exportSelected')
                        ->label(fn (): string => __('leads.actions.export'))
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->authorize(fn (): bool => Auth::user()?->can('leads.export') ?? false)
                        ->action(fn (Collection $records) => app(ExportLeads::class)->handle(Lead::query()->whereKey($records->modelKeys()))),
                    BulkAction::make('deleteSelected')
                        ->label(fn (): string => __('leads.actions.delete'))
                        ->icon(Heroicon::OutlinedTrash)
                        ->color('danger')
                        ->authorize(fn (): bool => Auth::user()?->can('leads.delete') ?? false)
                        ->requiresConfirmation()
                        ->modalDescription(fn (): string => __('leads.actions.delete_description'))
                        ->action(fn (Collection $records) => $records->each->delete()),
                ]),
            ]);
    }

    /**
     * @return array<string, Tab>
     */
    public static function tabs(): array
    {
        return [
            'all' => Tab::make(__('leads.tabs.all')),
            'accepted' => Tab::make(__('leads.tabs.accepted'))->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('status', [LeadStatus::Accepted, LeadStatus::AcceptedWithoutIntegrations])),
            'blocked' => Tab::make(__('leads.tabs.blocked'))->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', LeadStatus::Blocked)),
            'failed' => Tab::make(__('leads.tabs.failed'))->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', LeadStatus::IntegrationFailed)),
        ];
    }

    /**
     * "Exportar CSV" of what the table currently shows (tab, filters, search).
     */
    public static function exportAction(): Action
    {
        return Action::make('export')
            ->label(fn (): string => __('leads.actions.export_csv'))
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->authorize(fn (): bool => Auth::user()?->can('leads.export') ?? false)
            ->action(fn (Component $livewire) => app(ExportLeads::class)->handle($livewire->getFilteredSortedTableQuery()->clone()->reorder()));
    }
}
