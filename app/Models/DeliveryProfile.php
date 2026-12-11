<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Reusable audience and traffic filters of an account, assigned as the
 * default of a domain or as a page override (see PageVariantResolver).
 */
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
    use BelongsToAccount;

    protected $attributes = [
        'allowed_countries' => '[]',
        'allowed_devices' => '[]',
        'is_active' => true,
        'block_datacenter_ips' => false,
        'block_empty_referer' => false,
    ];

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
}
