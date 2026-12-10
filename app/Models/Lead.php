<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One form submission, including the ones blocked by a rule (with reason).
 */
#[Fillable(['site_id', 'form_id', 'page_id', 'page_variant_id', 'data', 'status', 'blocked_rule', 'block_reason', 'tags', 'utm', 'ip_hash', 'user_agent'])]
class Lead extends Model
{
    use BelongsToAccount;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'array',
            'tags' => 'array',
            'utm' => 'array',
            'status' => LeadStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Site, $this>
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * @return BelongsTo<Form, $this>
     */
    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class);
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * @return BelongsTo<PageVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(PageVariant::class, 'page_variant_id');
    }

    /**
     * @return HasMany<LeadDelivery, $this>
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(LeadDelivery::class)->latest('id');
    }

    /**
     * A name-like value of the submission, for lists.
     */
    public function displayName(): ?string
    {
        foreach ($this->data ?? [] as $key => $value) {
            if (is_string($value) && preg_match('/nome|name|nombre/i', (string) $key) === 1) {
                return $value;
            }
        }

        return null;
    }

    /**
     * The first e-mail address in the submission.
     */
    public function email(): ?string
    {
        foreach ($this->data ?? [] as $value) {
            if (is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false) {
                return $value;
            }
        }

        return null;
    }
}
