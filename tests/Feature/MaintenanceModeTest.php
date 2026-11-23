<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Settings\SystemSettings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function maintenance(bool $on): void
    {
        app(SystemSettings::class)->fill([
            'maintenance_enabled' => $on,
            'maintenance_message' => 'Voltamos logo',
        ])->save();
    }

    private function bypassUser(): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('system.access-during-maintenance'));

        return $user;
    }

    public function test_user_without_bypass_is_logged_out_when_maintenance_turns_on(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/painel')->assertOk();

        $this->maintenance(true);

        $this->actingAs($user)->get('/painel')->assertRedirect('/painel/login');
        $this->assertGuest();
    }

    public function test_user_without_bypass_cannot_log_in_during_maintenance(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass-123']);
        $this->maintenance(true);

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'secret-pass-123'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_user_with_bypass_sees_banner_during_maintenance(): void
    {
        $this->maintenance(true);

        $this->actingAs($this->bypassUser())->get('/painel')
            ->assertOk()
            ->assertSee(__('maintenance.banner'));
    }

    public function test_maintenance_never_blocks_administrator(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));
        $this->maintenance(true);

        $this->actingAs($admin)->get('/painel')->assertOk();
    }
}
