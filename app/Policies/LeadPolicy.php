<?php

namespace App\Policies;

use App\Models\User;

class LeadPolicy extends AccountOwnedPolicy
{
    protected function permissionGroup(): string
    {
        return 'leads';
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function export(User $user): bool
    {
        return $user->can('leads.export');
    }

    public function updateAny(User $user): bool
    {
        return $user->can('leads.update');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('leads.delete');
    }
}
