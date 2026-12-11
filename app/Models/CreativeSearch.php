<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Enums\CreativeSearchStatus;
use App\Enums\CreativeSearchType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A search in the ad library provider: what was asked and how many results
 * were new or already known.
 */
#[Fillable(['context_id', 'user_id', 'term', 'search_type', 'country', 'platform', 'active_only', 'status', 'new_count', 'known_count', 'error', 'completed_at'])]
class CreativeSearch extends Model
{
    use BelongsToAccount;

    protected function casts(): array
    {
        return [
            'status' => CreativeSearchStatus::class,
            'search_type' => CreativeSearchType::class,
            'active_only' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Context, $this>
     */
    public function context(): BelongsTo
    {
        return $this->belongsTo(Context::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Creative, $this>
     */
    public function creatives(): HasMany
    {
        return $this->hasMany(Creative::class);
    }
}
