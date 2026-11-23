<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_creates_the_initial_administrator(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin@admin.com')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->is_active);
        $this->assertTrue($admin->hasRole('Administrator'));
        $this->assertTrue(Hash::check('admin', $admin->password));
    }

    public function test_running_it_multiple_times_does_not_duplicate_the_administrator(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@admin.com')->count());
        $this->assertSame(1, User::where('email', 'admin@admin.com')->first()->roles()->count());
    }

    public function test_it_assigns_the_administrator_role_even_if_the_user_already_existed_without_it(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        User::factory()->create(['email' => 'admin@admin.com']);

        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(User::where('email', 'admin@admin.com')->first()->hasRole('Administrator'));
    }

    public function test_the_initial_administrator_can_authenticate_with_the_initial_password(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(auth()->attempt([
            'email' => 'admin@admin.com',
            'password' => 'admin',
        ]));
    }
}
