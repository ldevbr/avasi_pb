<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\NotificationCatalog;
use App\Support\PermissionCatalog;
use App\Support\SystemSettingsReader;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'is_active', 'avatar_path'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret', 'app_authentication_recovery_codes'])]
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, HasAvatar, HasLocalePreference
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
     * Inactive users never authenticate; the admin panel is for the platform
     * team only.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && ($panel->getId() !== 'admin' || $this->isPlatformStaff());
    }

    /**
     * Administrators and users holding any permission of the platform-team
     * groups (PermissionCatalog::STAFF_GROUPS).
     */
    public function isPlatformStaff(): bool
    {
        return $this->hasRole(Role::ADMINISTRATOR)
            || $this->getAllPermissions()->pluck('name')->intersect(PermissionCatalog::namesInGroups(PermissionCatalog::STAFF_GROUPS))->isNotEmpty();
    }

    /**
     * Avatar shown by Filament, served from the public disk.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('s3-public')->url($this->avatar_path) : null;
    }

    public function getAppAuthenticationSecret(): ?string
    {
        return $this->app_authentication_secret;
    }

    public function saveAppAuthenticationSecret(?string $secret): void
    {
        $this->app_authentication_secret = $secret;
        $this->save();
    }

    public function getAppAuthenticationHolderName(): string
    {
        return $this->email;
    }

    /**
     * @return array<string>|null
     */
    public function getAppAuthenticationRecoveryCodes(): ?array
    {
        return $this->app_authentication_recovery_codes;
    }

    /**
     * @param  array<string>|null  $codes
     */
    public function saveAppAuthenticationRecoveryCodes(?array $codes): void
    {
        $this->app_authentication_recovery_codes = $codes;
        $this->save();
    }

    /**
     * Notifications are always rendered in the system language.
     */
    public function preferredLocale(): string
    {
        return app(SystemSettingsReader::class)->locale();
    }

    /**
     * @return HasMany<PushSubscription, $this>
     */
    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    /**
     * @return HasMany<NotificationPreference, $this>
     */
    public function notificationPreferences(): HasMany
    {
        return $this->hasMany(NotificationPreference::class);
    }

    /**
     * Customer accounts this user belongs to; the pivot `role` holds an
     * `App\Enums\AccountRole` value.
     *
     * @return BelongsToMany<Account, $this>
     */
    public function accounts(): BelongsToMany
    {
        return $this->belongsToMany(Account::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * The account this user works in. Today a person has a single account,
     * so this is their first membership. Request code reads it through
     * `App\Support\CurrentAccount`, which caches it.
     */
    public function currentAccount(): ?Account
    {
        return $this->accounts()->orderBy('account_user.id')->first();
    }

    /**
     * Whether this user is a member of the account with id `$accountId`.
     * Policies use it to deny records of other accounts.
     */
    public function isMemberOfAccount(?int $accountId): bool
    {
        return $accountId !== null && $this->accounts()->whereKey($accountId)->exists();
    }

    /**
     * Channels this user receives `$type` through: catalog defaults overridden
     * by the user's saved preferences. Web Push only when a device is
     * subscribed.
     *
     * @return list<string>
     */
    public function notificationChannelsFor(string $type): array
    {
        $definition = NotificationCatalog::types()[$type] ?? null;

        if ($definition === null) {
            return [];
        }

        $overrides = $this->notificationPreferences()->where('type', $type)->pluck('enabled', 'channel');

        return collect($definition['channels'])
            ->filter(fn (string $channel): bool => (bool) ($overrides[$channel] ?? in_array($channel, $definition['defaults'], true)))
            ->reject(fn (string $channel): bool => $channel === 'webpush' && ! $this->pushSubscriptions()->exists())
            ->values()
            ->all();
    }

    /**
     * Whether this user is referenced by records that make deleting it
     * unsafe: the audit trail, files, announcements and customer accounts
     * (deleting an owner would orphan the account). Such users must be
     * deactivated instead. Modules that introduce their own user references
     * extend this check.
     */
    public function hasBlockingRelationsForDeletion(): bool
    {
        return Activity::query()
            ->where('causer_type', $this->getMorphClass())
            ->where('causer_id', $this->getKey())
            ->exists()
            || FileEntry::withTrashed()->where('created_by', $this->getKey())->exists()
            || Announcement::where('sent_by', $this->getKey())->exists()
            || $this->accounts()->exists();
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
            'app_authentication_secret' => 'encrypted',
            'app_authentication_recovery_codes' => 'encrypted:array',
        ];
    }
}
