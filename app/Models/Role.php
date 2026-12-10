<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Models\Role as SpatieRole;

/**
 * Extends the package's Role model to attach LogsActivity: changes to a role
 * (creation, renaming, permission sync) belong in the audit trail.
 * `config/permission.php` points `models.role` here.
 */
class Role extends SpatieRole
{
    use LogsActivity;

    /**
     * Name of the role that `Gate::before` grants full access.
     */
    public const ADMINISTRATOR = 'Administrator';

    /**
     * Name of the role held by every account owner (page builder customers).
     * Assigned by `App\Actions\CreateAccountForUser`.
     */
    public const CUSTOMER = 'Customer';

    /**
     * Roles the whole authorization model depends on (`Gate::before` grants
     * full access based on the `Administrator` name; account creation
     * assigns `Customer` by name). They can never be deleted through the
     * admin interface.
     *
     * @var list<string>
     */
    public const STRUCTURAL_NAMES = [self::ADMINISTRATOR, 'User', self::CUSTOMER];

    /**
     * Translated display name for a role name.
     */
    public static function label(string $name): string
    {
        $key = 'roles.names.'.$name;
        $label = __($key);

        return $label === $key ? $name : $label;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'guard_name'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('role');
    }

    /**
     * Whether this role is one the authorization model depends on.
     */
    public function isStructural(): bool
    {
        return in_array($this->name, self::STRUCTURAL_NAMES, true);
    }

    /**
     * Whether any user currently holds this role. Deleting a role in use
     * would silently strip its capabilities from those users.
     */
    public function isInUseByAnyUser(): bool
    {
        return User::role($this)->exists();
    }
}
