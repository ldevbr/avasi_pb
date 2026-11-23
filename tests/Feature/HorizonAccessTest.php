<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HorizonAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_horizon_requires_system_horizon_permission(): void
    {
        $this->get('/horizon')->assertForbidden();

        $this->actingAs(User::factory()->create())->get('/horizon')->assertForbidden();

        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('system.horizon'));

        $this->actingAs($user)->get('/horizon')->assertOk();
    }
}
