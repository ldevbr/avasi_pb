<?php

namespace App\Enums;

/**
 * Where a creative came from: the customer's ads account, an ad library
 * provider search, or added by hand (pasted link).
 */
enum CreativeSource: string
{
    case AdsAccount = 'ads_account';
    case LibraryProvider = 'library_provider';
    case Manual = 'manual';

    public function label(): string
    {
        return __('creatives.sources.'.$this->value);
    }
}
