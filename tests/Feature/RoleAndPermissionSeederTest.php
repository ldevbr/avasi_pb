<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Support\PermissionCatalog;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RoleAndPermissionSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_creates_exactly_the_catalog_permissions(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertEqualsCanonicalizing(PermissionCatalog::names(), Permission::pluck('name')->all());
        $this->assertEqualsCanonicalizing(['Administrator', 'User'], Role::pluck('name')->all());
        $this->assertSame(['files.view'], Role::findByName('User')->permissions->pluck('name')->all());
        $this->assertEqualsCanonicalizing(
            PermissionCatalog::names(),
            Role::findByName('Administrator')->permissions->pluck('name')->all(),
        );
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertSame(28, Permission::count());
        $this->assertSame(2, Role::count());
    }

    public function test_catalog_lists_the_spec_permissions(): void
    {
        $this->assertContains('system.access-during-maintenance', PermissionCatalog::names());
        $this->assertContains('files.force-delete', PermissionCatalog::names());
        $this->assertCount(28, PermissionCatalog::names());
    }

    public function test_catalog_labels_are_translated_for_every_locale(): void
    {
        foreach (['pt_BR', 'en', 'es'] as $locale) {
            app()->setLocale($locale);

            foreach (PermissionCatalog::groups() as $group) {
                $this->assertStringStartsNotWith('permissions.groups.', $group['label']);

                foreach ($group['permissions'] as $permission) {
                    $this->assertStringStartsNotWith('permissions.items', $permission['label']);
                    $this->assertNotSame('', $permission['description']);
                }
            }

            $this->assertStringStartsNotWith('roles.', Role::label('Administrator'));
            $this->assertStringStartsNotWith('roles.', Role::label('User'));
        }

        app()->setLocale('en');
        $this->assertSame('Administrator', Role::label('Administrator'));

        app()->setLocale('pt_BR');
        $this->assertSame('Usuário', Role::label('User'));
    }

    public function test_structural_roles(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertTrue(Role::findByName('Administrator')->isStructural());
        $this->assertTrue(Role::findByName('User')->isStructural());
        $this->assertFalse(Role::findOrCreate('Custom')->isStructural());
    }
}
