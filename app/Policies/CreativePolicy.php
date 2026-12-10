<?php

namespace App\Policies;

use App\Models\User;

class CreativePolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'creatives';
    }

    /**
     * Search the ad library provider or sync the ads account.
     */
    public function sync(User $user): bool
    {
        return $user->can($this->permission('sync'));
    }
}
