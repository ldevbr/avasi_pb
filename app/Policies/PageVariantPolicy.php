<?php

namespace App\Policies;

/**
 * Variants follow the page permissions.
 */
class PageVariantPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'pages';
    }
}
