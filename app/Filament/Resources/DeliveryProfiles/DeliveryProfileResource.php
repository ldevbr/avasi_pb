<?php

namespace App\Filament\Resources\DeliveryProfiles;

use App\Filament\Resources\DeliveryProfiles\Pages\ListDeliveryProfiles;
use App\Filament\Resources\DeliveryProfiles\Tables\DeliveryProfilesTable;
use App\Models\DeliveryProfile;
use App\Support\CurrentAccount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DeliveryProfileResource extends Resource
{
    protected static ?string $model = DeliveryProfile::class;

    protected static ?string $slug = 'perfis-de-entrega';

    protected static ?string $recordTitleAttribute = 'name';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    public static function canAccess(): bool
    {
        return app(CurrentAccount::class)->id() !== null && parent::canAccess();
    }

    public static function getNavigationGroup(): ?string
    {
        return 'library';
    }

    public static function getModelLabel(): string
    {
        return __('delivery_profiles.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('delivery_profiles.title');
    }

    public static function table(Table $table): Table
    {
        return DeliveryProfilesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ListDeliveryProfiles::route('/')];
    }
}
