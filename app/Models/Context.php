<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Enums\ContextType;
use Database\Factories\ContextFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * A node of the account's knowledge tree (company → product → offer...).
 * Children inherit the tabled data and the segmentation of their
 * ancestors; see `App\Actions\ResolveContext`.
 */
#[Fillable(['parent_id', 'type', 'name', 'niche', 'ticket', 'country', 'platforms', 'awareness'])]
class Context extends Model
{
    /** @use HasFactory<ContextFactory> */
    use BelongsToAccount, HasFactory, LogsActivity;

    public const array TICKETS = ['low', 'medium', 'high'];

    public const array AWARENESS = ['unaware', 'problem', 'solution', 'product', 'most_aware'];

    public const array PLATFORMS = ['meta', 'google', 'youtube', 'tiktok', 'linkedin', 'email'];

    /**
     * Segmentation fields: a child's value replaces the inherited one.
     */
    public const array SEGMENTATION = ['niche', 'ticket', 'country', 'platforms', 'awareness'];

    /**
     * Deepest tree accepted; also guards against a cycle in bad data.
     */
    public const int MAX_DEPTH = 8;

    protected function casts(): array
    {
        return [
            'type' => ContextType::class,
            'platforms' => 'array',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name', 'type', 'parent_id', ...self::SEGMENTATION])->logOnlyDirty()->dontLogEmptyChanges()->useLogName('context');
    }

    /**
     * @return BelongsTo<Context, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Context::class, 'parent_id');
    }

    /**
     * @return HasMany<Context, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Context::class, 'parent_id')->orderBy('name');
    }

    /**
     * @return HasMany<ContextEntry, $this>
     */
    public function entries(): HasMany
    {
        return $this->hasMany(ContextEntry::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return HasMany<ContextExclusion, $this>
     */
    public function exclusions(): HasMany
    {
        return $this->hasMany(ContextExclusion::class);
    }

    /**
     * Creatives catalogued in this context.
     *
     * @return HasMany<Creative, $this>
     */
    public function creatives(): HasMany
    {
        return $this->hasMany(Creative::class);
    }

    /**
     * Creatives of other contexts linked to this one too.
     *
     * @return BelongsToMany<Creative, $this>
     */
    public function linkedCreatives(): BelongsToMany
    {
        return $this->belongsToMany(Creative::class)->withTimestamps();
    }

    /**
     * @return MorphToMany<Site, $this>
     */
    public function sites(): MorphToMany
    {
        return $this->morphedByMany(Site::class, 'contextable');
    }

    /**
     * @return MorphToMany<Page, $this>
     */
    public function pages(): MorphToMany
    {
        return $this->morphedByMany(Page::class, 'contextable');
    }

    /**
     * @return MorphToMany<PageVariant, $this>
     */
    public function pageVariants(): MorphToMany
    {
        return $this->morphedByMany(PageVariant::class, 'contextable');
    }

    /**
     * @return MorphToMany<Form, $this>
     */
    public function forms(): MorphToMany
    {
        return $this->morphedByMany(Form::class, 'contextable');
    }

    /**
     * Ancestors from the root down to this context, this one included.
     *
     * @return Collection<int, Context>
     */
    public function chain(): Collection
    {
        $chain = [$this];
        $node = $this;

        while ($node->parent_id !== null && count($chain) < self::MAX_DEPTH) {
            $node = $node->parent;

            if ($node === null || in_array($node->id, array_map(fn (Context $context): int => $context->id, $chain), true)) {
                break;
            }

            array_unshift($chain, $node);
        }

        return new Collection($chain);
    }

    /**
     * Ids of every context below this one, any depth.
     *
     * @return list<int>
     */
    public function descendantIds(): array
    {
        $parents = Context::query()->whereNotNull('parent_id')->pluck('parent_id', 'id');
        $found = [];
        $queue = [$this->id];

        while ($queue !== []) {
            $current = array_shift($queue);

            foreach ($parents as $id => $parentId) {
                if ($parentId === $current && ! in_array($id, $found, true)) {
                    $found[] = $id;
                    $queue[] = $id;
                }
            }
        }

        return $found;
    }

    /**
     * "Company › Product › Offer".
     */
    public function pathLabel(): string
    {
        return $this->chain()->pluck('name')->implode(' › ');
    }
}
