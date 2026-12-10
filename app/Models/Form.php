<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\HasContexts;
use App\PageBuilder\FormSchema;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * A form of a site: typed fields, IF/THEN rules, what happens after the
 * submission, integrations and protection (shapes in App\PageBuilder\FormSchema).
 * Form blocks keep only the form id.
 */
#[Fillable(['site_id', 'name', 'fields', 'rules', 'settings'])]
class Form extends Model
{
    use BelongsToAccount, HasContexts, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fields' => 'array',
            'rules' => 'array',
            'settings' => 'array',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['name'])->logOnlyDirty()->dontLogEmptyChanges()->useLogName('form');
    }

    /**
     * @return BelongsTo<Site, $this>
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * @return HasMany<Lead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Settings with defaults for anything missing.
     *
     * @return array<string, mixed>
     */
    public function resolvedSettings(): array
    {
        return array_replace(FormSchema::defaultSettings(), $this->settings ?? []);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function fieldList(): array
    {
        return array_values($this->fields ?? []);
    }
}
