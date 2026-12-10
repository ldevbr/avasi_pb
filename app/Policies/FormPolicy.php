<?php

namespace App\Policies;

class FormPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'forms';
    }
}
