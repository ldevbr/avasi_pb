<?php

namespace Tests\Feature;

use App\Settings\SystemSettings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PasswordResetToggleTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function toggle(bool $enabled): void
    {
        app(SystemSettings::class)->fill(['password_reset_enabled' => $enabled])->save();
    }

    public function test_forgot_password_link_hidden_and_routes_404_when_disabled(): void
    {
        $this->toggle(false);

        $this->get('/painel/login')->assertOk()->assertDontSee('password-reset');
        $this->get('/painel/password-reset/request')->assertNotFound();
    }

    public function test_forgot_password_link_shown_when_enabled(): void
    {
        $this->toggle(true);

        $this->get('/painel/login')->assertOk()->assertSee('password-reset');
        $this->get('/painel/password-reset/request')->assertOk();
    }
}
