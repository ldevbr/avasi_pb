<?php

namespace App\Filament\Resources\DeliveryProfiles\Pages;

use App\Filament\Resources\DeliveryProfiles\DeliveryProfileResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListDeliveryProfiles extends ListRecords
{
    protected static string $resource = DeliveryProfileResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return __('delivery_profiles.intro');
    }
}
