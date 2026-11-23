<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Ensures the initial administrator account exists, is verified and holds
     * the Administrator role. The password is only set when the account is
     * created, so re-seeding never resets a changed credential. Running this
     * seeder repeatedly must not create duplicate users or roles.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (! $admin->hasRole(Role::ADMINISTRATOR)) {
            $admin->assignRole(Role::ADMINISTRATOR);
        }
    }
}
