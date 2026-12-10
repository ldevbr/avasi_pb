<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return $user->can('users.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->can('users.update')
            && (! $model->hasRole(Role::ADMINISTRATOR) || $user->hasRole(Role::ADMINISTRATOR));
    }

    /**
     * Determine whether the user can activate the model.
     */
    public function activate(User $user, User $model): bool
    {
        return $user->can('users.activate');
    }

    /**
     * Determine whether the user can deactivate the model.
     */
    public function deactivate(User $user, User $model): bool
    {
        return $user->can('users.deactivate');
    }

    /**
     * Determine whether the user can reset the model's password.
     */
    public function resetPassword(User $user, User $model): bool
    {
        return $user->can('users.reset-password');
    }

    /**
     * Determine whether the user can manage the model's roles.
     */
    public function manageRoles(User $user, User $model): bool
    {
        return $user->can('users.manage-roles');
    }

    /**
     * Determine whether the user can create a customer account for the
     * model. It grants the Customer role, so it needs role management.
     */
    public function createAccount(User $user, User $model): bool
    {
        return $user->can('users.manage-roles');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * This only gates visibility/capability. Structural invariants (a user
     * cannot delete themselves, the last Administrator cannot be deleted, a
     * user with history cannot be deleted at all, see
     * App\Models\User::hasBlockingRelationsForDeletion()) are enforced in the
     * delete action itself, so a blocked deletion explains why.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->can('users.delete');
    }
}
