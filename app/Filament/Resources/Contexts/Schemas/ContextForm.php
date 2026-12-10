<?php

namespace App\Filament\Resources\Contexts\Schemas;

use App\Enums\ContextType;
use App\Models\Context;
use App\Support\ContextTree;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;

/**
 * Fields of the create/edit context modals.
 */
class ContextForm
{
    /**
     * @return array<int, mixed>
     */
    public static function fields(?Context $editing = null, bool $withParent = true): array
    {
        return [
            Grid::make(['default' => 1, 'sm' => 2])->schema([
                TextInput::make('name')
                    ->label(fn (): string => __('contexts.fields.context.name'))
                    ->placeholder(fn (): string => __('contexts.placeholders.name'))
                    ->required()
                    ->maxLength(120)
                    ->autofocus(),
                Select::make('type')
                    ->label(fn (): string => __('contexts.fields.context.type'))
                    ->options(fn (): array => ContextType::options())
                    ->default(ContextType::Company->value)
                    ->selectablePlaceholder(false)
                    ->required(),
                Select::make('parent_id')
                    ->label(fn (): string => __('contexts.fields.context.parent'))
                    ->placeholder(fn (): string => __('contexts.placeholders.root'))
                    ->helperText(fn (): string => __('contexts.help.parent'))
                    ->options(fn (): array => ContextTree::options($editing))
                    ->searchable()
                    ->visible($withParent)
                    ->columnSpanFull(),
            ]),
        ];
    }
}
