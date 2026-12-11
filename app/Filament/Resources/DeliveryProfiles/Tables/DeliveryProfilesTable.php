<?php

namespace App\Filament\Resources\DeliveryProfiles\Tables;

use App\Actions\DeleteDeliveryProfile;
use App\Actions\SaveDeliveryProfile;
use App\Filament\Resources\DeliveryProfiles\Schemas\DeliveryProfileForm;
use App\Models\DeliveryProfile;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class DeliveryProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->emptyStateHeading(fn (): string => __('delivery_profiles.empty'))
            ->emptyStateDescription(fn (): string => __('delivery_profiles.intro'))
            ->columns([
                TextColumn::make('name')->label(fn (): string => __('delivery_profiles.name'))->searchable()->sortable()->weight('semibold'),
                TextColumn::make('allowed_countries')->label(fn (): string => __('delivery_profiles.countries'))->badge()
                    ->limitList(3)->placeholder(fn (): string => __('delivery_profiles.any')),
                TextColumn::make('allowed_devices')->label(fn (): string => __('delivery_profiles.devices'))->badge()
                    ->formatStateUsing(fn (string $state): string => DeliveryProfileForm::devices()[$state] ?? $state)
                    ->placeholder(fn (): string => __('delivery_profiles.any')),
                IconColumn::make('is_active')->label(fn (): string => __('delivery_profiles.active'))->boolean(),
            ])
            ->headerActions([
                self::formAction('createDeliveryProfile', 'create', Heroicon::OutlinedPlus)
                    ->authorize('create', DeliveryProfile::class),
            ])
            ->recordActions([
                self::formAction('editDeliveryProfile', 'edit', Heroicon::OutlinedPencilSquare)
                    ->authorize('update')
                    ->fillForm(fn (DeliveryProfile $record): array => [
                        ...$record->only(['name', 'allowed_countries', 'allowed_devices', 'is_active', 'block_datacenter_ips', 'required_query_params', 'block_empty_referer']),
                        'blocked_asns' => array_map('strval', $record->blocked_asns ?? []),
                    ]),
                self::deleteAction(),
            ]);
    }

    private static function deleteAction(): Action
    {
        return Action::make('deleteDeliveryProfile')
            ->label(fn (): string => __('delivery_profiles.delete'))
            ->icon(Heroicon::OutlinedTrash)
            ->color('danger')
            ->authorize('delete')
            ->requiresConfirmation()
            ->modalHeading(fn (): string => __('delivery_profiles.delete_heading'))
            ->modalDescription(function (DeliveryProfile $record): string {
                $usage = DeleteDeliveryProfile::usage($record);

                if ($usage['pages'] === 0 && $usage['domains'] === 0) {
                    return __('delivery_profiles.delete_unused');
                }

                return __('delivery_profiles.delete_used', [
                    'pages' => trans_choice('delivery_profiles.pages_count', $usage['pages']),
                    'domains' => trans_choice('delivery_profiles.domains_count', $usage['domains']),
                ]);
            })
            ->action(function (DeliveryProfile $record): void {
                app(DeleteDeliveryProfile::class)->handle($record);

                Notification::make()->title(__('delivery_profiles.deleted'))->success()->send();
            });
    }

    private static function formAction(string $name, string $label, Heroicon $icon): Action
    {
        return Action::make($name)->label(fn (): string => __("delivery_profiles.{$label}"))->icon($icon)
            ->modalHeading(fn (): string => __("delivery_profiles.{$label}"))
            ->modalWidth('2xl')
            ->schema(fn (): array => DeliveryProfileForm::fields())
            ->action(function (array $data, ?DeliveryProfile $record): void {
                app(SaveDeliveryProfile::class)->handle($data, $record);

                Notification::make()->title(__('delivery_profiles.saved'))->success()->send();
            });
    }
}
