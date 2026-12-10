<?php

namespace App\Models;

use App\Concerns\BelongsToAccount;
use App\Concerns\HasContexts;
use App\Enums\DomainRole;
use App\Enums\SiteStatus;
use App\PageBuilder\Theme;
use Database\Factories\SiteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * A customer site: a set of pages served on one or more domains. Every
 * site has a temporary `temp-*` domain (see `App\Actions\CreateSite`).
 */
#[Fillable(['name', 'slug', 'status'])]
class Site extends Model
{
    /** @use HasFactory<SiteFactory> */
    use BelongsToAccount, HasContexts, HasFactory, LogsActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SiteStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'slug', 'status'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('site');
    }

    /**
     * @return HasMany<Domain, $this>
     */
    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    /**
     * @return HasOne<Domain, $this>
     */
    public function primaryDomain(): HasOne
    {
        return $this->hasOne(Domain::class)->where('role', DomainRole::Primary);
    }

    /**
     * @return HasOne<SiteTheme, $this>
     */
    public function themeRecord(): HasOne
    {
        return $this->hasOne(SiteTheme::class);
    }

    /**
     * The site's theme, or the default one when none was saved.
     */
    public function theme(): Theme
    {
        return $this->themeRecord?->theme() ?? Theme::defaults();
    }

    /**
     * @return HasMany<Page, $this>
     */
    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    /**
     * @return HasMany<Menu, $this>
     */
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * @return HasMany<Form, $this>
     */
    public function forms(): HasMany
    {
        return $this->hasMany(Form::class);
    }

    /**
     * @return HasMany<Lead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function isArchived(): bool
    {
        return $this->status === SiteStatus::Archived;
    }
}
