<?php

namespace Tests\Feature\Actions;

use App\Actions\UnpublishPage;
use App\Enums\PageState;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class UnpublishPageTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_takes_the_page_off_the_air_and_keeps_the_draft(): void
    {
        $page = $this->pageWith(draft: [$this->makeBlock('hero.centered')], published: [$this->makeBlock('cta.banner')]);

        app(UnpublishPage::class)->handle($page);

        $this->assertSame(PageState::Draft, $page->refresh()->state());
        $this->assertNull($this->variantOf($page)->publishedVersion);
        $this->assertSame(['hero.centered'], $this->draftComponents($page));
    }
}
