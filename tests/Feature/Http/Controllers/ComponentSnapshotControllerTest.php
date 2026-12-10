<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Tests\Concerns\MakesComponentFixtures;
use Tests\TestCase;

class ComponentSnapshotControllerTest extends TestCase
{
    use MakesComponentFixtures;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function signedUrl(string $component): string
    {
        Artisan::call('components:preview-urls', ['components' => [$component]]);

        return json_decode(Artisan::output(), true)[$component];
    }

    public function test_signed_link_renders_a_component_in_review_on_the_neutral_theme_without_login(): void
    {
        $this->useComponentFixtures();
        $this->makeComponent('hero.generated', ['status' => 'review']);

        $response = $this->get($this->signedUrl('hero.generated'));

        $response->assertOk();
        $response->assertSee(__('components.samples.hero_title'));
        $response->assertSee('--c-primary: 37 99 235;', false);
        $response->assertHeader('X-Robots-Tag', 'noindex');
    }

    public function test_link_with_a_changed_signature_is_refused(): void
    {
        $url = $this->signedUrl('hero.centered');

        $this->get(substr($url, 0, -1).(str_ends_with($url, '0') ? '1' : '0'))->assertForbidden();
    }

    public function test_expired_link_is_refused(): void
    {
        $url = $this->signedUrl('hero.centered');

        $this->travel(2)->hours();

        $this->get($url)->assertForbidden();
    }

    public function test_unknown_component_gets_no_link(): void
    {
        $this->artisan('components:preview-urls', ['components' => ['hero.nope']])
            ->expectsOutputToContain(__('components.commands.unknown_component', ['key' => 'hero.nope']))
            ->assertFailed();
    }
}
