<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

/**
 * Hidden components are never mounted in the underlying Livewire schema, so
 * fields gated by `visible()` (password, status, roles) cannot be changed by
 * tampering with the request.
 */
class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(fn (): string => __('users.fields.name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label(fn (): string => __('users.fields.email'))
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label(fn (): string => __('users.fields.password'))
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->rule(Password::default())
                    ->visible(fn (string $operation, ?User $record): bool => $operation === 'create'
                        || ($record !== null && (auth()->user()?->can('resetPassword', $record) ?? false)))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255)
                    ->helperText(fn (): string => __('users.fields.password_helper')),
                Toggle::make('is_active')
                    ->label(fn (): string => __('users.fields.is_active'))
                    ->default(true)
                    ->visible(fn (string $operation, ?User $record): bool => $operation === 'create'
                        || ($record !== null && (auth()->user()?->can('activate', $record) ?? false) && (auth()->user()?->can('deactivate', $record) ?? false)))
                    ->helperText(fn (): string => __('users.fields.is_active_helper')),
                Select::make('roles')
                    ->label(fn (): string => __('users.fields.roles'))
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Role $role): string => Role::label($role->name))
                    ->multiple()
                    ->preload()
                    ->visible(fn (): bool => auth()->user()?->can('users.manage-roles') ?? false),
            ]);
    }
}
