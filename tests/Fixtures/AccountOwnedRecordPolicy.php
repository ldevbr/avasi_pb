<?php

namespace Tests\Fixtures;

use App\Policies\AccountOwnedPolicy;

class AccountOwnedRecordPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'sites';
    }
}
