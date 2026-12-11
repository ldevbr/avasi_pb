<?php

namespace App\Policies;

class DeliveryProfilePolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'delivery_profiles';
    }
}
