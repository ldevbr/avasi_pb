<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\InteractsWithAttachments;
use App\Enums\ContextEntryKind;
use Database\Factories\ContextEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;

/**
 * One row of a context table (a product fact, a competitor, an audience,
 * a brand voice rule or a note). `data` holds the kind's fields; notes
 * carry attachments.
 */
#[Fillable(['context_id', 'kind', 'data', 'position'])]
class ContextEntry extends Model implements HasMedia
{
    /** @use HasFactory<ContextEntryFactory> */
    use BelongsToAccount, HasFactory, InteractsWithAttachments, LogsActivity;

    protected function casts(): array
    {
        return [
            'kind' => ContextEntryKind::class,
            'data' => 'array',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['kind', 'data'])->logOnlyDirty()->dontLogEmptyChanges()->useLogName('context');
    }

    /**
     * @return BelongsTo<Context, $this>
     */
    public function context(): BelongsTo
    {
        return $this->belongsTo(Context::class);
    }

    public function value(string $field): ?string
    {
        $value = $this->data[$field] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }

    public function title(): string
    {
        return (string) $this->value($this->kind->titleField());
    }

    /**
     * Key that a keyed kind overrides by (case and spacing insensitive).
     */
    public function overrideKey(): string
    {
        return mb_strtolower(preg_replace('/\s+/', ' ', trim($this->title())) ?? '');
    }
}
