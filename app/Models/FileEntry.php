<?php

namespace App\Models;

use App\Concerns\InteractsWithAttachments;
use App\Enums\FileEntryType;
use Database\Factories\FileEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Spatie\MediaLibrary\HasMedia;

#[Fillable(['parent_id', 'type', 'name', 'mime_type', 'size', 'created_by'])]
class FileEntry extends Model implements HasMedia
{
    /** @use HasFactory<FileEntryFactory> */
    use HasFactory, InteractsWithAttachments, SoftDeletes;

    public function registerMediaCollections(): void
    {
        $this->registerAttachmentCollection('file', singleFile: true);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => FileEntryType::class];
    }

    /**
     * @return BelongsTo<FileEntry, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id')->withTrashed();
    }

    /**
     * @return HasMany<FileEntry, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isFolder(): bool
    {
        return $this->type === FileEntryType::Folder;
    }

    /**
     * Parent chain, root first (excludes the entry itself).
     *
     * @return Collection<int, FileEntry>
     */
    public function ancestors(): Collection
    {
        $chain = new Collection;
        $current = $this->parent_id === null ? null : $this->parent;

        while ($current !== null) {
            $chain->prepend($current);
            $current = $current->parent_id === null ? null : $current->parent;
        }

        return $chain;
    }

    /**
     * Ids of every descendant, trashed ones included.
     *
     * @return list<int>
     */
    public function descendantIds(): array
    {
        $ids = [];
        $level = [$this->getKey()];

        while ($level !== []) {
            $level = self::withTrashed()->whereIn('parent_id', $level)->pluck('id')->all();
            $ids = [...$ids, ...$level];
        }

        return $ids;
    }
}
