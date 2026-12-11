<?php

namespace App\Filament\Admin\Resources\Permissions\Tables;

use App\Models\Permission;
use App\Support\PermissionCatalog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PermissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('roles'))
            ->columns([
                TextColumn::make('name')
                    ->label(fn (): string => __('permissions.resource.fields.permission'))
                    ->formatStateUsing(fn (string $state): string => PermissionCatalog::label($state))
                    ->description(fn (string $state): string => $state)
                    ->searchable(),
                TextColumn::make('module')
                    ->label(fn (): string => __('permissions.resource.fields.module'))
                    ->state(fn (Permission $record): string => PermissionCatalog::groupLabel($record->name))
                    ->badge(),
                TextColumn::make('roles_count')
                    ->label(fn (): string => __('permissions.resource.fields.roles'))
                    ->badge(),
            ]);
    }
}
