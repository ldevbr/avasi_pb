<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Support\PlatformHosts;
use Database\Factories\DomainFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * A hostname that serves a site. `hostname` is unique across the platform
 * and always stored normalized (`App\Support\Hostname`).
 */
#[Fillable(['site_id', 'hostname', 'kind', 'role', 'status', 'verified_at', 'provisioned_at', 'last_checked_at', 'last_error'])]
class Domain extends Model
{
    /** @use HasFactory<DomainFactory> */
    use BelongsToAccount, HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => DomainKind::class,
            'role' => DomainRole::class,
            'status' => DomainStatus::class,
            'verified_at' => 'datetime',
            'provisioned_at' => 'datetime',
            'last_checked_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['hostname', 'role', 'status'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('domain');
    }

    /**
     * @return BelongsTo<Site, $this>
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /** @return BelongsTo<DeliveryProfile, $this> */
    public function deliveryProfile(): BelongsTo
    {
        return $this->belongsTo(DeliveryProfile::class);
    }

    public function isTemporary(): bool
    {
        return $this->kind === DomainKind::Temporary;
    }

    public function isPrimary(): bool
    {
        return $this->role === DomainRole::Primary;
    }

    public function isActive(): bool
    {
        return $this->status === DomainStatus::Active;
    }

    /**
     * Public URL of `$path` on this domain.
     */
    public function url(string $path = '/'): string
    {
        return PlatformHosts::url($this->hostname, $path);
    }
}
