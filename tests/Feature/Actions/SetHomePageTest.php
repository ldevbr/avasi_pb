<?php

namespace Tests\Feature\Actions;

use App\Actions\SetHomePage;
use App\Models\Page;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SetHomePageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_moves_the_home_flag_within_the_site_only(): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $home = Page::factory()->for($site)->home()->create();
        $offer = Page::factory()->for($site)->create();
        $otherSiteHome = Page::factory()->for(Site::factory()->for($site->account))->home()->create();

        app(SetHomePage::class)->handle($offer);

        $this->assertTrue($offer->refresh()->is_home);
        $this->assertFalse($home->refresh()->is_home);
        $this->assertTrue($otherSiteHome->refresh()->is_home);
    }
}
