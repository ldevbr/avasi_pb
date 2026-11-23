<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, LogsActivity, Notifiable;

    /**
     * Administrative changes to a user are audited. The password itself is
     * never logged.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'is_active'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('user');
    }

    /**
     * Inactive users can never authenticate into the panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Whether this user is referenced by records that make deleting it
     * unsafe: today, the audit trail. Such users must be deactivated instead.
     * Modules that introduce their own user references extend this check.
     */
    public function hasBlockingRelationsForDeletion(): bool
    {
        return Activity::query()
            ->where('causer_type', $this->getMorphClass())
            ->where('causer_id', $this->getKey())
            ->exists()
            || FileEntry::withTrashed()->where('created_by', $this->getKey())->exists();
    }

    /**
     * Whether this user holds the Administrator role and no other active
     * Administrator exists. Deactivating, deleting or stripping the role from
     * such a user would lock everyone out of the panel.
     */
    public function isLastActiveAdministrator(): bool
    {
        if (! $this->hasRole(Role::ADMINISTRATOR)) {
            return false;
        }

        return ! static::role(Role::ADMINISTRATOR)
            ->where('is_active', true)
            ->whereKeyNot($this->getKey())
            ->exists();
    }

    /**
     * Translation key explaining why `$actor` may not deactivate this user,
     * or null when deactivation is allowed. Single source of the rule for
     * every deactivation path (table action and edit form).
     */
    public function deactivationBlockReason(?self $actor): ?string
    {
        if ($actor !== null && $this->is($actor)) {
            return 'users.lockout.self_deactivate';
        }

        if ($this->isLastActiveAdministrator()) {
            return 'users.lockout.last_administrator_deactivate';
        }

        return null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }
}
