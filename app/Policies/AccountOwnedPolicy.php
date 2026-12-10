<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base policy for models that use `App\Concerns\BelongsToAccount`.
 *
 * Every ability needs the catalog permission `{group}.{ability}`; abilities
 * on a record also need the record to belong to one of the user's accounts.
 * This is the second line of defense behind the global scope: a record that
 * reached the policy without the scope (a direct id lookup, a bug) is still
 * denied. Administrator passes through `Gate::before`.
 */
abstract class AccountOwnedPolicy
{
    /**
     * Permission group of the model in `App\Support\PermissionCatalog`,
     * for example `sites`.
     */
    abstract protected function permissionGroup(): string;

    public function viewAny(User $user): bool
    {
        return $user->can($this->permission('view'));
    }

    public function view(User $user, Model $record): bool
    {
        return $this->allowsOnRecord($user, 'view', $record);
    }

    public function create(User $user): bool
    {
        return $user->can($this->permission('create'));
    }

    public function update(User $user, Model $record): bool
    {
        return $this->allowsOnRecord($user, 'update', $record);
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->allowsOnRecord($user, 'delete', $record);
    }

    /**
     * Whether `$user` holds the permission for `$ability` and is a member of
     * the account that owns `$record`.
     */
    protected function allowsOnRecord(User $user, string $ability, Model $record): bool
    {
        return $user->can($this->permission($ability))
            && $user->isMemberOfAccount($record->getAttribute('account_id'));
    }

    protected function permission(string $ability): string
    {
        return $this->permissionGroup().'.'.$ability;
    }
}
