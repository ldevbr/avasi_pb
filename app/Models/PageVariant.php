<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\HasContexts;
use App\Enums\PageVariantStatus;
use App\Enums\PageVersionStatus;
use Database\Factories\PageVariantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * One version of a page's content (A, B, C...). Holds at most one draft,
 * one scheduled and one published version.
 */
#[Fillable(['page_id', 'key', 'name', 'weight', 'status'])]
class PageVariant extends Model
{
    /** @use HasFactory<PageVariantFactory> */
    use BelongsToAccount, HasContexts, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PageVariantStatus::class,
            'weight' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * @return HasMany<PageVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(PageVersion::class);
    }

    /**
     * @return HasOne<PageVersion, $this>
     */
    public function draftVersion(): HasOne
    {
        return $this->hasOne(PageVersion::class)->where('status', PageVersionStatus::Draft);
    }

    /**
     * @return HasOne<PageVersion, $this>
     */
    public function publishedVersion(): HasOne
    {
        return $this->hasOne(PageVersion::class)->where('status', PageVersionStatus::Published);
    }

    /**
     * @return HasOne<PageVersion, $this>
     */
    public function scheduledVersion(): HasOne
    {
        return $this->hasOne(PageVersion::class)->where('status', PageVersionStatus::Scheduled);
    }

    /**
     * @return HasMany<PageStat, $this>
     */
    public function stats(): HasMany
    {
        return $this->hasMany(PageStat::class);
    }

    /**
     * Name shown in lists: "A · Controle", or just the key.
     */
    public function label(): string
    {
        return filled($this->name) ? "{$this->key} · {$this->name}" : $this->key;
    }

    /**
     * Blocks the editor shows: the draft, else what is published.
     *
     * @return list<array<string, mixed>>
     */
    public function workingBlocks(): array
    {
        return ($this->draftVersion ?? $this->publishedVersion)?->blocks ?? [];
    }
}
