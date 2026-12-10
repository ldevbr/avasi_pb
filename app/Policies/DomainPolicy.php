<?php

namespace App\Policies;

class DomainPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'domains';
    }
}
