<?php

namespace App\Enums;

/**
 * Temporary: the `temp-*` subdomain every site gets, never removable.
 * Custom: a customer's own domain, verified through DNS.
 */
enum DomainKind: string
{
    case Temporary = 'temporary';
    case Custom = 'custom';

    public function label(): string
    {
        return __('domains.kinds.'.$this->value);
    }
}
