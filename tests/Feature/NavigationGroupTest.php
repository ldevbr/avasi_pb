<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\User;
use App\Settings\SystemSettings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class NavigationGroupTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function userWithHorizon(): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('system.horizon'));

        return $user;
    }

    public function test_horizon_item_is_rendered_under_the_translated_settings_group(): void
    {
        $response = $this->actingAs($this->userWithHorizon())->get('/painel')->assertOk();

        $response->assertSeeInOrder([
            __('navigation.groups.settings'),
            __('navigation.items.horizon'),
        ]);
        $response->assertDontSee('>settings<', false);
        $response->assertDontSee('>'.PHP_EOL.'settings'.PHP_EOL, false);
    }

    public function test_horizon_item_group_is_translated_in_english(): void
    {
        app(SystemSettings::class)->fill(['locale' => 'en'])->save();

        $response = $this->actingAs($this->userWithHorizon())->get('/painel')->assertOk();

        $response->assertSeeInOrder(['Settings', 'Queues (Horizon)']);
        $response->assertDontSee('>settings<', false);
    }

    public function test_horizon_item_is_hidden_without_permission(): void
    {
        $this->actingAs(User::factory()->create())->get('/painel')
            ->assertOk()
            ->assertDontSee(__('navigation.items.horizon'));
    }
}
