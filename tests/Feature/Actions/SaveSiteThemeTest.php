<?php

namespace Tests\Feature\Actions;

use App\Actions\ResetSiteTheme;
use App\Actions\SaveSiteTheme;
use App\Models\Site;
use App\PageBuilder\Theme;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SaveSiteThemeTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function site(): Site
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    public function test_saves_validated_tokens_and_reset_returns_to_the_default(): void
    {
        $site = $this->site();
        $tokens = Theme::defaults()->toArray();
        $tokens['colors']['primary'] = '#16a34a';
        $tokens['heading_font'] = 'poppins';

        app(SaveSiteTheme::class)->handle($site, $tokens);

        $this->assertSame('#16A34A', $site->refresh()->theme()->colors['primary']);
        $this->assertSame('poppins', $site->theme()->headingFont);

        app(ResetSiteTheme::class)->handle($site);

        $this->assertEquals(Theme::defaults(), $site->refresh()->theme());
    }

    public function test_rejects_invalid_tokens_without_saving(): void
    {
        $site = $this->site();
        $tokens = Theme::defaults()->toArray();
        $tokens['colors']['primary'] = 'url(evil)';

        try {
            app(SaveSiteTheme::class)->handle($site, $tokens);
            $this->fail('An invalid color should have been rejected.');
        } catch (ValidationException $exception) {
            $this->assertSame([__('themes.validation.color')], $exception->errors()['colors.primary']);
            $this->assertNull($site->themeRecord()->first());
        }
    }
}
