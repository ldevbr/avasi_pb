<?php

namespace Tests\Concerns;

use App\Models\Page;
use App\Models\PageVariant;
use App\Models\PageVersion;
use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\Support\CurrentAccount;

/**
 * Builds pages the way the editor leaves them: variant A with a draft
 * and/or a published version. The site's account becomes the current one.
 */
trait CreatesPages
{
    /**
     * A block of `$component` with its default content plus `$overrides`.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function makeBlock(string $component, array $overrides = []): array
    {
        return array_replace_recursive(BlockData::create(app(ComponentRegistry::class)->get($component)), $overrides);
    }

    /**
     * @param  list<array<string, mixed>>|null  $draft  blocks of the draft (null: no draft)
     * @param  list<array<string, mixed>>|null  $published  blocks of the published version (null: none)
     * @param  array<string, mixed>  $attributes
     */
    protected function pageWith(?array $draft = [], ?array $published = null, ?Site $site = null, array $attributes = []): Page
    {
        $site ??= Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        $page = Page::factory()->for($site)->create($attributes);
        $variant = PageVariant::factory()->for($page)->create();

        if ($published !== null) {
            PageVersion::factory()->for($variant, 'variant')->published()->withBlocks($published)->create();
        }

        if ($draft !== null) {
            PageVersion::factory()->for($variant, 'variant')->withBlocks($draft)->create();
        }

        return $page;
    }

    protected function variantOf(Page $page): PageVariant
    {
        return $page->mainVariant()->firstOrFail();
    }

    /**
     * Component keys of the draft, in order.
     *
     * @return list<string>
     */
    protected function draftComponents(Page $page): array
    {
        return array_column($this->variantOf($page)->draftVersion()->firstOrFail()->blocks, 'component');
    }
}
