<?php

namespace App\Policies;

class MenuPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'menus';
    }
}
