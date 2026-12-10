<?php

namespace App\Filament\Resources\Sites\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(fn (): string => __('sites.sections.details.title'))
                    ->description(fn (): string => __('sites.sections.details.description'))
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label(fn (): string => __('sites.fields.name'))
                            ->required()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
