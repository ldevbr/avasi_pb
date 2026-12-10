<?php

namespace App\Actions;

use App\Models\Page;
use App\Support\PagePath;
use Illuminate\Validation\ValidationException;

/**
 * Address, title and SEO of a page.
 */
class UpdatePageSettings
{
    /**
     * @param  array{path?: string, title?: string, meta_description?: string|null, noindex?: bool}  $settings
     */
    public function handle(Page $page, array $settings): Page
    {
        $changes = [];

        if (array_key_exists('path', $settings)) {
            $error = CreatePage::pathError($page->site, (string) $settings['path'], $page);

            if ($error !== null) {
                throw ValidationException::withMessages(['path' => __($error)]);
            }

            $changes['path'] = PagePath::normalize((string) $settings['path']);
        }

        if (array_key_exists('title', $settings)) {
            $title = trim((string) $settings['title']);

            if ($title === '' || mb_strlen($title) > 255) {
                throw ValidationException::withMessages(['title' => __('pages.validation.title_required')]);
            }

            $changes['title'] = $title;
        }

        if (array_key_exists('meta_description', $settings)) {
            $description = trim((string) $settings['meta_description']);

            if (mb_strlen($description) > 320) {
                throw ValidationException::withMessages(['meta_description' => __('pages.validation.description_max')]);
            }

            $changes['meta_description'] = $description === '' ? null : $description;
        }

        if (array_key_exists('noindex', $settings)) {
            $changes['noindex'] = (bool) $settings['noindex'];
        }

        $page->update($changes);

        return $page;
    }
}
