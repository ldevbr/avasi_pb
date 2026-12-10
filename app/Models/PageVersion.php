<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Enums\PageVersionStatus;
use Database\Factories\PageVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Snapshot of a variant's blocks (see `App\PageBuilder\BlockData`).
 */
#[Fillable(['page_variant_id', 'status', 'blocks', 'note', 'published_at', 'scheduled_for', 'created_by'])]
class PageVersion extends Model
{
    /** @use HasFactory<PageVersionFactory> */
    use BelongsToAccount, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PageVersionStatus::class,
            'blocks' => 'array',
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<PageVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(PageVariant::class, 'page_variant_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
