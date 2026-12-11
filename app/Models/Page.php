<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\HasContexts;
use App\Enums\PageDeliveryMode;
use App\Enums\PageState;
use App\Enums\PageVariantStatus;
use App\Enums\PageVersionStatus;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * An address of a site (`/oferta`). It has no content of its own: the
 * content lives in the versions of its variants. The home page is served at
 * `/`; its own path redirects there.
 */
#[Fillable(['site_id', 'path', 'title', 'meta_description', 'noindex', 'is_home', 'delivery_mode', 'sticky_days', 'delivery_rules'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use BelongsToAccount, HasContexts, HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'noindex' => 'boolean',
            'is_home' => 'boolean',
            'delivery_mode' => PageDeliveryMode::class,
            'delivery_rules' => 'array',
            'sticky_days' => 'integer',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['path', 'title', 'is_home', 'noindex'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('page');
    }

    /**
     * @return BelongsTo<Site, $this>
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * @return HasMany<PageVariant, $this>
     */
    public function variants(): HasMany
    {
        return $this->hasMany(PageVariant::class)->orderBy('key');
    }

    /** @return HasMany<PageVariant, $this> */
    public function deliverableVariants(): HasMany
    {
        return $this->variants()
            ->where('status', '!=', PageVariantStatus::Paused)
            ->whereHas('publishedVersion');
    }

    /**
     * The variant served while delivery is "single" (the first one, A).
     *
     * @return HasOne<PageVariant, $this>
     */
    public function mainVariant(): HasOne
    {
        return $this->hasOne(PageVariant::class)->oldestOfMany();
    }

    /**
     * @return HasManyThrough<PageVersion, PageVariant, $this>
     */
    public function versions(): HasManyThrough
    {
        return $this->hasManyThrough(PageVersion::class, PageVariant::class);
    }

    /**
     * Daily visits and conversions of every variant of the page.
     *
     * @return HasManyThrough<PageStat, PageVariant, $this>
     */
    public function stats(): HasManyThrough
    {
        return $this->hasManyThrough(PageStat::class, PageVariant::class);
    }

    /**
     * Address visitors use: `/` for the home page.
     */
    public function publicPath(): string
    {
        return $this->is_home ? '/' : $this->path;
    }

    /**
     * Publishing state across the variants. Uses the `has_*_version`
     * attributes when the query loaded them (see `scopeWithState`).
     */
    public function state(): PageState
    {
        $has = fn (PageVersionStatus $status): bool => (bool) ($this->getAttribute("has_{$status->value}_version")
            ?? $this->versions()->where('page_versions.status', $status)->exists());

        return match (true) {
            $has(PageVersionStatus::Published) && $has(PageVersionStatus::Draft) => PageState::UnpublishedChanges,
            $has(PageVersionStatus::Published) => PageState::Published,
            $has(PageVersionStatus::Scheduled) => PageState::Scheduled,
            default => PageState::Draft,
        };
    }

    public function isPublished(): bool
    {
        return in_array($this->state(), [PageState::Published, PageState::UnpublishedChanges], true);
    }

    /**
     * Loads, per page, whether a draft, scheduled or published version
     * exists, so `state()` needs no extra query.
     *
     * @param  Builder<self>  $query
     */
    public function scopeWithState($query): void
    {
        foreach ([PageVersionStatus::Draft, PageVersionStatus::Scheduled, PageVersionStatus::Published] as $status) {
            $query->withExists(["versions as has_{$status->value}_version" => fn ($versions) => $versions->where('page_versions.status', $status)]);
        }
    }
}
