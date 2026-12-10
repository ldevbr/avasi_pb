<?php

namespace App\Enums;

enum CreativeResult: string
{
    case Winner = 'winner';
    case Loser = 'loser';

    public function label(): string
    {
        return __('creatives.results.'.$this->value);
    }

    public function color(): string
    {
        return $this === self::Winner ? 'success' : 'danger';
    }
}
