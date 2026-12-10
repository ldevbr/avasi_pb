<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An inherited entry hidden in a context (and so in its descendants).
 */
#[Fillable(['context_id', 'context_entry_id'])]
class ContextExclusion extends Model
{
    use BelongsToAccount;

    /**
     * @return BelongsTo<ContextEntry, $this>
     */
    public function entry(): BelongsTo
    {
        return $this->belongsTo(ContextEntry::class, 'context_entry_id');
    }
}
