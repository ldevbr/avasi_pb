<?php

namespace Tests\Feature;

use App\Models\User;
use App\Settings\SystemSettings;
use Database\Seeders\RoleAndPermissionSeeder;
use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SystemSettingsTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Administrator');

        return $user;
    }

    public function test_brand_name_changes_on_next_request_without_cache_clear(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/painel')->assertOk()->assertDontSee('Acme Gestão');

        app(SystemSettings::class)->fill(['site_name' => 'Acme Gestão'])->save();

        $this->actingAs($admin)->get('/painel')->assertOk()->assertSee('Acme Gestão');
    }

    public function test_login_page_shows_the_configured_brand_name(): void
    {
        app(SystemSettings::class)->fill(['site_name' => 'Acme Gestão'])->save();

        $this->get('/painel/login')->assertOk()->assertSee('Acme Gestão');
    }

    public function test_switching_locale_translates_navigation_on_next_request(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/painel')->assertOk()->assertSee('Acesso');

        app(SystemSettings::class)->fill(['locale' => 'en'])->save();

        $this->actingAs($admin)->get('/painel')->assertOk()->assertSee('Access')->assertDontSee('Acesso');
    }

    public function test_request_applies_mail_sender_and_display_timezone(): void
    {
        app(SystemSettings::class)->fill([
            'mail_from_name' => 'Acme',
            'mail_from_address' => 'contato@acme.test',
            'timezone' => 'America/Manaus',
            'locale' => 'es',
        ])->save();

        $this->actingAs($this->admin())->get('/painel')->assertOk();

        $this->assertSame('Acme', config('mail.from.name'));
        $this->assertSame('contato@acme.test', config('mail.from.address'));
        $this->assertSame('America/Manaus', FilamentTimezone::get());
        $this->assertSame('es', app()->getLocale());
        $this->assertSame('es', Carbon::getLocale());
    }

    public function test_manifest_uses_site_name_and_primary_color(): void
    {
        app(SystemSettings::class)->fill([
            'site_name' => 'Acme Gestão',
            'primary_color' => '#ff5500',
        ])->save();

        $this->get('/manifest.webmanifest')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json')
            ->assertJson([
                'name' => 'Acme Gestão',
                'short_name' => 'Acme Gestão',
                'start_url' => '/painel',
                'display' => 'standalone',
                'theme_color' => '#ff5500',
            ])
            ->assertJsonPath('icons.0.src', '/images/pwa/icon-192.png')
            ->assertJsonPath('icons.2.purpose', 'maskable');
    }

    public function test_neutral_pwa_icons_exist(): void
    {
        foreach (['icon-192.png' => 192, 'icon-512.png' => 512, 'icon-maskable-512.png' => 512, 'apple-touch-icon.png' => 180, 'badge-72.png' => 72] as $file => $size) {
            $path = public_path('images/pwa/'.$file);

            $this->assertFileExists($path);
            $this->assertSame([$size, $size], array_slice(getimagesize($path) ?: [], 0, 2), $file);
        }
    }

    public function test_stored_dates_stay_utc_when_timezone_changes(): void
    {
        Carbon::setTestNow('2026-03-10 15:00:00');

        $admin = $this->admin();
        $rawBefore = DB::table('users')->where('id', $admin->id)->value('created_at');

        app(SystemSettings::class)->fill(['timezone' => 'Asia/Tokyo'])->save();

        $this->actingAs($admin)->get('/painel')->assertOk();

        $this->assertSame('Asia/Tokyo', FilamentTimezone::get());
        $this->assertSame('UTC', config('app.timezone'));
        $this->assertSame('UTC', date_default_timezone_get());
        $this->assertSame('2026-03-10 15:00:00', $rawBefore);
        $this->assertSame($rawBefore, DB::table('users')->where('id', $admin->id)->value('created_at'));

        $later = User::factory()->create();

        $this->assertSame('2026-03-10 15:00:00', DB::table('users')->where('id', $later->id)->value('created_at'));
    }
}
