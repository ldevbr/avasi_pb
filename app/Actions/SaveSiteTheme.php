<?php

namespace App\Actions;

use App\Models\Site;
use App\Models\SiteTheme;
use App\PageBuilder\Theme;
use Illuminate\Validation\ValidationException;

/**
 * Saves the theme tokens of a site after strict validation (log `theme`).
 */
class SaveSiteTheme
{
    /**
     * @param  array<string, mixed>  $tokens
     */
    public function handle(Site $site, array $tokens): Theme
    {
        $errors = Theme::validationErrors($tokens);

        if ($errors !== []) {
            throw ValidationException::withMessages(array_map(fn (string $key): string => __($key), $errors));
        }

        $theme = Theme::fromArray($tokens);

        $record = SiteTheme::query()->firstOrNew(['site_id' => $site->id]);
        $record->account_id = $site->account_id;
        $record->tokens = $theme->toArray();
        $record->save();

        return $theme;
    }
}
