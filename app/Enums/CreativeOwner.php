<?php

namespace App\Enums;

enum CreativeOwner: string
{
    case Own = 'own';
    case Competitor = 'competitor';

    public function label(): string
    {
        return __('creatives.owners.'.$this->value);
    }

    public function color(): string
    {
        return $this === self::Own ? 'primary' : 'warning';
    }
}
