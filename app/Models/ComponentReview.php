<?php

namespace App\Models;

use App\Enums\ComponentReviewStatus;
use Database\Factories\ComponentReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Decision on one component in review (key `category.name`). Only approved
 * and rejected are stored; no row means pending.
 */
class ComponentReview extends Model
{
    /** @use HasFactory<ComponentReviewFactory> */
    use HasFactory;

    public const string CACHE_KEY = 'component-reviews.decisions';

    protected $fillable = ['component', 'status', 'reviewed_by', 'reviewed_at'];

    protected function casts(): array
    {
        return [
            'status' => ComponentReviewStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Component key => status value of every decision, cached until the next
     * change. Empty while the table does not exist (fresh install).
     *
     * @return array<string, string>
     */
    public static function decisions(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn (): array => Schema::hasTable('component_reviews')
                ? self::query()->pluck('status', 'component')->map(fn (ComponentReviewStatus $status): string => $status->value)->all()
                : []);
        } catch (Throwable) {
            return [];
        }
    }
}
