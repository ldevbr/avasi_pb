<?php

namespace App\Enums;

enum PageVariantStatus: string
{
    case Active = 'active';
    case Paused = 'paused';
    case RuleOnly = 'rule_only';
}
