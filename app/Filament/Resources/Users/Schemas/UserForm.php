<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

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
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255)
                    ->helperText(fn (): string => __('users.fields.password_helper')),
                Toggle::make('is_active')
                    ->label(fn (): string => __('users.fields.is_active'))
                    ->default(true)
                    ->helperText(fn (): string => __('users.fields.is_active_helper')),
                // Hidden components are never mounted in the underlying
                // Livewire schema, so a user without this permission cannot
                // sync roles even by tampering with the request.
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
