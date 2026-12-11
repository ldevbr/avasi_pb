<?php

namespace App\Filament\Admin\Resources\Users\Tables;

use App\Actions\CreateAccountForUser;
use App\Filament\Concerns\BlocksUnsafeDeletion;
use App\Models\Role;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class UsersTable
{
    use BlocksUnsafeDeletion;

    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withExists('accounts'))
            ->columns([
                TextColumn::make('name')
                    ->label(fn (): string => __('users.fields.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(fn (): string => __('users.fields.email'))
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label(fn (): string => __('users.fields.roles'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Role::label($state)),
                IconColumn::make('is_active')
                    ->label(fn (): string => __('users.fields.is_active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(fn (): string => __('users.fields.created_at'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(fn (): string => __('users.fields.updated_at'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(fn (): string => __('users.filters.status'))
                    ->placeholder(fn (): string => __('users.filters.all'))
                    ->trueLabel(fn (): string => __('users.filters.active'))
                    ->falseLabel(fn (): string => __('users.filters.inactive')),
                SelectFilter::make('roles')
                    ->label(fn (): string => __('users.filters.role'))
                    ->relationship('roles', 'name')
                    ->options(fn (): array => Role::query()->pluck('name', 'id')
                        ->map(fn (string $name): string => Role::label($name))
                        ->all())
                    ->multiple(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label(fn (): string => __('users.actions.edit')),
                Action::make('activate')
                    ->label(fn (): string => __('users.actions.activate'))
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->authorize('activate')
                    ->visible(fn (User $record): bool => ! $record->is_active)
                    ->requiresConfirmation()
                    ->action(function (User $record): void {
                        $record->update(['is_active' => true]);

                        Notification::make()
                            ->title(__('users.notifications.activated'))
                            ->success()
                            ->send();
                    }),
                Action::make('deactivate')
                    ->label(fn (): string => __('users.actions.deactivate'))
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->authorize('deactivate')
                    ->visible(fn (User $record): bool => $record->is_active)
                    ->requiresConfirmation()
                    ->before(function (Action $action, User $record): void {
                        $reason = $record->deactivationBlockReason(Auth::user());

                        if ($reason !== null) {
                            static::haltWithNotification($action, __($reason));
                        }
                    })
                    ->action(function (User $record): void {
                        $record->update(['is_active' => false]);

                        Notification::make()
                            ->title(__('users.notifications.deactivated'))
                            ->success()
                            ->send();
                    }),
                DeleteAction::make()
                    ->label(fn (): string => __('users.actions.delete'))
                    ->modalHeading(fn (): string => __('users.actions.delete_heading'))
                    ->modalDescription(fn (): string => __('users.actions.delete_description'))
                    ->before(function (Action $action, User $record): void {
                        if ($record->id === Auth::id()) {
                            static::haltWithNotification($action, __('users.delete_blocked.self'));

                            return;
                        }

                        if ($record->isLastActiveAdministrator()) {
                            static::haltWithNotification($action, __('users.delete_blocked.last_administrator'));

                            return;
                        }

                        if ($record->hasBlockingRelationsForDeletion()) {
                            static::haltWithNotification(
                                $action,
                                __('users.delete_blocked.has_relations_title'),
                                __('users.delete_blocked.has_relations_body'),
                            );
                        }
                    }),
                Action::make('createAccount')
                    ->label(fn (): string => __('users.actions.create_account'))
                    ->icon(Heroicon::OutlinedBuildingStorefront)
                    ->color('gray')
                    ->authorize('createAccount')
                    ->visible(fn (User $record): bool => ! ($record->accounts_exists ?? $record->accounts()->exists()))
                    ->modalHeading(fn (): string => __('users.actions.create_account'))
                    ->modalDescription(fn (): string => __('users.actions.create_account_description'))
                    ->modalSubmitActionLabel(fn (): string => __('users.actions.create_account_submit'))
                    ->fillForm(fn (User $record): array => ['account_name' => $record->name])
                    ->schema([
                        TextInput::make('account_name')
                            ->label(fn (): string => __('users.fields.account_name'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->action(function (array $data, User $record): void {
                        app(CreateAccountForUser::class)->handle($record, $data['account_name']);

                        Notification::make()
                            ->title(__('users.notifications.account_created'))
                            ->success()
                            ->send();
                    }),
                Action::make('resetPassword')
                    ->label(fn (): string => __('users.actions.reset_password'))
                    ->icon(Heroicon::OutlinedKey)
                    ->color('gray')
                    ->authorize('resetPassword')
                    ->schema([
                        TextInput::make('password')
                            ->label(fn (): string => __('users.fields.new_password'))
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8),
                    ])
                    ->action(function (array $data, User $record): void {
                        $record->update(['password' => $data['password']]);

                        Notification::make()
                            ->title(__('users.notifications.password_reset'))
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
