<?php

namespace App\Filament\Resources\Contexts\Pages;

use App\Filament\Resources\Contexts\ContextResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListContexts extends ListRecords
{
    protected static string $resource = ContextResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return __('contexts.subheading');
    }

    protected function getHeaderActions(): array
    {
        return [ContextResource::createAction()];
    }
}
