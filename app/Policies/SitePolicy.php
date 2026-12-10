<?php

namespace App\Policies;

class SitePolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'sites';
    }
}
