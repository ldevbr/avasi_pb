<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('roles.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Role $role): bool
    {
        return $user->can('roles.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('roles.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Role $role): bool
    {
        return $user->can('roles.update');
    }

    /**
     * Determine whether the user can manage the model's permissions.
     */
    public function managePermissions(User $user, Role $role): bool
    {
        return $user->can('roles.manage-permissions');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * This only gates visibility/capability. Structural invariants (a role
     * every user relies on, or a role currently assigned to a user) are
     * enforced separately in the delete action itself, so an authorized user
     * always sees the action but a blocked deletion explains why instead of
     * silently disappearing (see App\Models\Role::STRUCTURAL_NAMES).
     */
    public function delete(User $user, Role $role): bool
    {
        return $user->can('roles.delete');
    }
}
