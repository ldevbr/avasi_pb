<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * One webhook attempt for a lead.
 */
#[Fillable(['lead_id', 'url', 'status_code', 'success', 'error'])]
class LeadDelivery extends Model
{
    use BelongsToAccount;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['success' => 'boolean'];
    }
}
