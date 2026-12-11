<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DeliveryProfilePolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'delivery_profiles';
    }

    protected function allowsOnRecord(User $user, string $ability, Model $record): bool
    {
        return $user->can($this->permission($ability))
            && $user->isMemberOfAccount($record->getAttribute('tenant_id'));
    }
}
