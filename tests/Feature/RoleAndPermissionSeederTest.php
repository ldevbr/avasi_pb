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
        $this->assertEqualsCanonicalizing(['Administrator', 'User', 'Customer'], Role::pluck('name')->all());
        $this->assertSame(['files.view'], Role::findByName('User')->permissions->pluck('name')->all());
        $this->assertEqualsCanonicalizing([
            'sites.view',
            'sites.create',
            'sites.update',
            'sites.delete',
            'delivery_profiles.view',
            'delivery_profiles.create',
            'delivery_profiles.update',
            'delivery_profiles.delete',
            'domains.view',
            'domains.create',
            'domains.update',
            'domains.delete',
            'pages.view',
            'pages.create',
            'pages.update',
            'pages.delete',
            'pages.publish',
            'themes.view',
            'themes.update',
            'components.view',
            'components.create',
            'components.delete',
            'menus.view',
            'menus.create',
            'menus.update',
            'menus.delete',
            'forms.view',
            'forms.create',
            'forms.update',
            'forms.delete',
            'leads.view',
            'leads.update',
            'leads.export',
            'leads.delete',
            'contexts.view',
            'contexts.create',
            'contexts.update',
            'contexts.delete',
            'creatives.view',
            'creatives.create',
            'creatives.update',
            'creatives.delete',
            'creatives.sync',
        ], Role::findByName('Customer')->permissions->pluck('name')->all());
        $this->assertEqualsCanonicalizing(
            PermissionCatalog::names(),
            Role::findByName('Administrator')->permissions->pluck('name')->all(),
        );
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertSame(72, Permission::count());
        $this->assertSame(3, Role::count());
    }

    public function test_catalog_lists_the_spec_permissions(): void
    {
        $this->assertContains('system.access-during-maintenance', PermissionCatalog::names());
        $this->assertContains('files.force-delete', PermissionCatalog::names());
        $this->assertContains('sites.view', PermissionCatalog::names());
        $this->assertContains('domains.delete', PermissionCatalog::names());
        $this->assertCount(72, PermissionCatalog::names());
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
            $this->assertStringStartsNotWith('roles.', Role::label('Customer'));
        }

        app()->setLocale('en');
        $this->assertSame('Administrator', Role::label('Administrator'));

        app()->setLocale('pt_BR');
        $this->assertSame('Usuário', Role::label('User'));
        $this->assertSame('Cliente', Role::label('Customer'));
    }

    public function test_structural_roles(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertTrue(Role::findByName('Administrator')->isStructural());
        $this->assertTrue(Role::findByName('User')->isStructural());
        $this->assertTrue(Role::findByName('Customer')->isStructural());
        $this->assertFalse(Role::findOrCreate('Custom')->isStructural());
    }
}
