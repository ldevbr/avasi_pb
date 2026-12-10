<?php

namespace App\Policies;

class ContextEntryPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'contexts';
    }
}
