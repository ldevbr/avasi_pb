<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\PageBuilder\Theme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Saved theme tokens of a site. A site without one uses the default theme.
 */
#[Fillable(['site_id', 'tokens'])]
class SiteTheme extends Model
{
    use BelongsToAccount, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tokens' => 'array',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['tokens'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('theme');
    }

    /**
     * @return BelongsTo<Site, $this>
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function theme(): Theme
    {
        return Theme::fromArray($this->tokens);
    }
}
