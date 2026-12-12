<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Enums\AutomationTaskStatus;
use Database\Factories\AutomationTaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Work handed to the external automation service (ad library scraping,
 * lead enrichment...). The `uuid` travels in both directions with the
 * `account_id`; the answer is applied by the handler of its `type`
 * (see App\Support\AutomationTypes).
 */
#[Fillable(['type', 'payload', 'status', 'result', 'error', 'sent_at', 'completed_at'])]
class AutomationTask extends Model
{
    /** @use HasFactory<AutomationTaskFactory> */
    use BelongsToAccount, HasFactory, HasUuids;

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'result' => 'array',
            'status' => AutomationTaskStatus::class,
            'sent_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * The record the answer belongs to (a creative search, a lead...).
     *
     * @return MorphTo<Model, $this>
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
