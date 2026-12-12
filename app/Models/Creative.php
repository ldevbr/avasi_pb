<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\InteractsWithAttachments;
use App\Enums\CreativeOwner;
use App\Enums\CreativeResult;
use App\Enums\CreativeSource;
use Database\Factories\CreativeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;

/**
 * An ad catalogued in a context, own or from a competitor, in the shape of
 * the ad library. Unique per (account, source, external id); a discarded
 * creative stays in the table so new searches never bring it back.
 */
#[Fillable(['context_id', 'creative_search_id', 'source', 'external_id', 'owner', 'advertiser', 'platforms', 'is_active', 'started_at', 'body', 'headline', 'cta', 'link', 'details_url', 'image_url', 'video_url', 'media_type', 'hook', 'angle', 'tags', 'result', 'is_reference', 'discarded_at', 'discard_reason'])]
class Creative extends Model implements HasMedia
{
    /** @use HasFactory<CreativeFactory> */
    use BelongsToAccount, HasFactory, InteractsWithAttachments, LogsActivity;

    public const array PLATFORMS = ['facebook', 'instagram', 'messenger', 'audience_network', 'youtube', 'google', 'tiktok'];

    public const array MEDIA_TYPES = ['image', 'video'];

    protected function casts(): array
    {
        return [
            'source' => CreativeSource::class,
            'owner' => CreativeOwner::class,
            'result' => CreativeResult::class,
            'platforms' => 'array',
            'tags' => 'array',
            'is_active' => 'boolean',
            'is_reference' => 'boolean',
            'started_at' => 'date',
            'discarded_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['owner', 'hook', 'angle', 'tags', 'result', 'is_reference', 'discarded_at', 'context_id'])->logOnlyDirty()->dontLogEmptyChanges()->useLogName('creative');
    }

    public function registerMediaCollections(): void
    {
        $this->registerAttachmentCollection('media', singleFile: true);
    }

    /**
     * @return BelongsTo<Context, $this>
     */
    public function context(): BelongsTo
    {
        return $this->belongsTo(Context::class);
    }

    /**
     * Other contexts this creative is linked to.
     *
     * @return BelongsToMany<Context, $this>
     */
    public function linkedContexts(): BelongsToMany
    {
        return $this->belongsToMany(Context::class)->withTimestamps();
    }

    /**
     * @return BelongsTo<CreativeSearch, $this>
     */
    public function search(): BelongsTo
    {
        return $this->belongsTo(CreativeSearch::class, 'creative_search_id');
    }

    /**
     * Creatives catalogued in the context or linked to it.
     *
     * @param  Builder<Creative>  $query
     */
    public function scopeInContext(Builder $query, Context $context): void
    {
        $query->where(fn (Builder $query) => $query
            ->where('context_id', $context->id)
            ->orWhereHas('linkedContexts', fn (Builder $linked) => $linked->whereKey($context->id)));
    }

    /**
     * @param  Builder<Creative>  $query
     */
    public function scopeCatalogued(Builder $query): void
    {
        $query->whereNull('discarded_at');
    }

    public function isDiscarded(): bool
    {
        return $this->discarded_at !== null;
    }

    /**
     * Domain of the ad's link, as the library shows it ("ALFA.COM.BR").
     */
    public function linkDomain(): ?string
    {
        $host = $this->link !== null ? parse_url($this->link, PHP_URL_HOST) : null;

        return is_string($host) ? mb_strtoupper(preg_replace('/^www\./i', '', $host) ?? $host) : null;
    }
}
