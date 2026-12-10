<?php

namespace App\Policies;

class SavedBlockPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'components';
    }
}
