<?php

namespace App\Enums;

/**
 * How a page picks the variant a visitor gets. Only Single is served until
 * A/B and rules arrive (step 6).
 */
enum PageDeliveryMode: string
{
    case Single = 'single';
    case Ab = 'ab';
    case RulesAb = 'rules_ab';

    public function label(): string
    {
        return __('pages.delivery_modes.'.$this->value);
    }
}
