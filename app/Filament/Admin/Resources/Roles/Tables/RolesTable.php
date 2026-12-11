<?php

namespace App\Filament\Admin\Resources\Roles\Tables;

use App\Filament\Concerns\BlocksUnsafeDeletion;
use App\Models\Role;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RolesTable
{
    use BlocksUnsafeDeletion;

    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('permissions'))
            ->columns([
                TextColumn::make('name')
                    ->label(fn (): string => __('roles.resource.fields.name'))
                    ->formatStateUsing(fn (string $state): string => Role::label($state))
                    ->description(fn (string $state): string => $state)
                    ->searchable(),
                TextColumn::make('permissions_count')
                    ->label(fn (): string => __('roles.resource.fields.permissions'))
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(fn (): string => __('roles.resource.fields.created_at'))
                    ->dateTime(fn (): string => __('common.datetime_format'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make()
                    ->label(fn (): string => __('roles.resource.actions.edit')),
                static::configureDeleteAction(DeleteAction::make()),
            ]);
    }

    /**
     * Shared by the table and the edit page: the delete action explains why a
     * structural role or a role held by users cannot be removed.
     */
    public static function configureDeleteAction(DeleteAction $action): DeleteAction
    {
        return $action
            ->label(fn (): string => __('roles.resource.actions.delete'))
            ->modalHeading(fn (): string => __('roles.resource.actions.delete_heading'))
            ->modalDescription(fn (): string => __('roles.resource.actions.delete_description'))
            ->before(function (Action $action, Role $record): void {
                if ($record->isStructural()) {
                    static::haltWithNotification($action, __('roles.resource.delete_blocked.structural'));

                    return;
                }

                if ($record->isInUseByAnyUser()) {
                    static::haltWithNotification(
                        $action,
                        __('roles.resource.delete_blocked.in_use_title'),
                        __('roles.resource.delete_blocked.in_use_body'),
                    );
                }
            });
    }
}
