<?php

namespace Tests\Feature\Actions;

use App\Actions\DeletePage;
use App\Models\Page;
use App\Models\PageVariant;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class DeletePageTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    public function test_deleting_the_home_page_hands_home_to_the_oldest_remaining_page(): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $home = $this->pageWith(site: $site, attributes: ['is_home' => true]);
        $older = Page::factory()->for($site)->create();
        $newer = Page::factory()->for($site)->create();

        app(DeletePage::class)->handle($home);

        $this->assertModelMissing($home);
        $this->assertTrue($older->refresh()->is_home);
        $this->assertFalse($newer->refresh()->is_home);
        $this->assertSame(0, PageVariant::query()->where('page_id', $home->id)->count());
    }
}
