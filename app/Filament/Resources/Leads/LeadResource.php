<?php

namespace App\Filament\Resources\Leads;

use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\Leads\Tables\LeadsTable;
use App\Models\Lead;
use App\Support\CurrentAccount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/**
 * Every form submission of the account, including the blocked ones.
 */
class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $slug = 'leads';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return app(CurrentAccount::class)->get() !== null && parent::canAccess();
    }

    public static function getModelLabel(): string
    {
        return __('leads.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('leads.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('leads.navigation');
    }

    public static function table(Table $table): Table
    {
        return LeadsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLeads::route('/'),
        ];
    }
}
