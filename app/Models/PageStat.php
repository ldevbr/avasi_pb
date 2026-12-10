<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Daily counters of a page variant (written by App\PageBuilder\PageStats).
 * Only read through variants or pages of the current account.
 */
class PageStat extends Model
{
    protected $table = 'page_stats_daily';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['date' => 'date', 'visits' => 'integer', 'conversions' => 'integer'];
    }

    /**
     * @return BelongsTo<PageVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(PageVariant::class, 'page_variant_id');
    }
}
