<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Leads\Tables\LeadsTable;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return __('leads.subheading');
    }

    public function getTabs(): array
    {
        return LeadsTable::tabs();
    }

    protected function getHeaderActions(): array
    {
        return [LeadsTable::exportAction()];
    }
}
