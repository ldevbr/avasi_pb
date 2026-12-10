<?php

namespace App\Policies;

class ContextPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'contexts';
    }
}
