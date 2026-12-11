<?php

namespace App\Models;

use App\Support\CurrentAccount;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

#[Fillable([
    'name',
    'allowed_countries',
    'allowed_devices',
    'is_active',
    'blocked_asns',
    'block_datacenter_ips',
    'required_query_params',
    'block_empty_referer',
])]
class DeliveryProfile extends Model
{
    public const string TENANT_SCOPE = 'tenant';

    protected $attributes = [
        'allowed_countries' => '[]',
        'allowed_devices' => '[]',
        'is_active' => true,
        'block_datacenter_ips' => false,
        'block_empty_referer' => false,
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(self::TENANT_SCOPE, function (Builder $query): void {
            $tenantId = app(CurrentAccount::class)->id();

            if ($tenantId === null) {
                $query->whereRaw('0 = 1');

                return;
            }

            $query->where($query->qualifyColumn('tenant_id'), $tenantId);
        });

        static::creating(function (self $profile): void {
            $profile->tenant_id ??= app(CurrentAccount::class)->id()
                ?? throw new LogicException('Cannot create a delivery profile without a current account.');
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'allowed_countries' => 'array',
            'allowed_devices' => 'array',
            'is_active' => 'boolean',
            'blocked_asns' => 'array',
            'block_datacenter_ips' => 'boolean',
            'required_query_params' => 'array',
            'block_empty_referer' => 'boolean',
        ];
    }

    /** @return BelongsTo<Account, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'tenant_id');
    }
}
