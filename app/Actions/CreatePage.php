<?php

namespace App\Actions;

use App\Enums\PageDeliveryMode;
use App\Enums\PageVariantStatus;
use App\Enums\PageVersionStatus;
use App\Models\Menu;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\Site;
use App\Models\User;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\Support\PagePath;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Creates a page with its variant A and a draft: a copy of `$source`, or a
 * starter with the site's navigation and footer. The first page of a site
 * becomes its home page.
 */
class CreatePage
{
    public function __construct(private readonly ComponentRegistry $registry) {}

    /**
     * Translation key of the problem with `$path` on `$site`, or null.
     */
    public static function pathError(Site $site, string $path, ?Page $ignore = null): ?string
    {
        $normalized = PagePath::normalize($path);

        if ($normalized === null) {
            return 'pages.validation.path_invalid';
        }

        if (PagePath::isReserved($normalized)) {
            return 'pages.validation.path_reserved';
        }

        $taken = Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)
            ->where('site_id', $site->id)
            ->where('path', $normalized)
            ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->exists();

        return $taken ? 'pages.validation.path_taken' : null;
    }

    public function handle(Site $site, string $path, string $title, ?Page $source = null, ?User $actor = null): Page
    {
        $error = self::pathError($site, $path);

        if ($error !== null) {
            throw ValidationException::withMessages(['path' => __($error)]);
        }

        $title = trim($title);

        if ($title === '') {
            throw ValidationException::withMessages(['title' => __('pages.validation.title_required')]);
        }

        return DB::transaction(function () use ($site, $path, $title, $source, $actor): Page {
            $page = new Page([
                'site_id' => $site->id,
                'path' => PagePath::normalize($path),
                'title' => $title,
                'meta_description' => $source?->meta_description,
                'is_home' => ! Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)->where('site_id', $site->id)->exists(),
                'delivery_mode' => PageDeliveryMode::Single,
            ]);
            $page->account_id = $site->account_id;
            $page->save();

            $variant = new PageVariant(['key' => 'A', 'weight' => 100, 'status' => PageVariantStatus::Active]);
            $variant->account_id = $site->account_id;
            $page->variants()->save($variant);

            $version = new PageVersion([
                'status' => PageVersionStatus::Draft,
                'blocks' => $source !== null ? $source->mainVariant?->workingBlocks() ?? [] : $this->starterBlocks($site),
                'created_by' => $actor?->getKey(),
            ]);
            $version->account_id = $site->account_id;
            $variant->versions()->save($version);

            return $page;
        });
    }

    /**
     * Navigation on top and footer at the bottom, branded with the site name.
     *
     * @return list<array<string, mixed>>
     */
    private function starterBlocks(Site $site): array
    {
        $menuIds = Menu::withoutGlobalScope(Menu::ACCOUNT_SCOPE)->where('site_id', $site->id)->orderBy('id')->pluck('id')->all();

        $navigation = BlockData::create($this->registry->get('navigation.simple'));
        $navigation['data']['brand'] = $site->name;
        $navigation['data']['menu'] = $menuIds[0] ?? null;

        $footer = BlockData::create($this->registry->get('footer.simple'));
        $footer['data']['brand'] = $site->name;
        $footer['data']['copyright'] = '© '.now()->year.' '.$site->name;
        $footer['data']['menu'] = $menuIds[1] ?? null;

        return [$navigation, $footer];
    }
}
