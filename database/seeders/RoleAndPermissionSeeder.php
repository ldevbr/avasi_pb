<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Catalog groups granted to the `Customer` role: the page builder
     * capabilities over the customer's own account.
     *
     * @var list<string>
     */
    private const CUSTOMER_GROUPS = ['sites', 'domains', 'pages', 'delivery_profiles', 'themes', 'components', 'menus', 'forms', 'leads', 'contexts', 'creatives'];

    /**
     * Seed the permissions of the catalog and the structural roles.
     *
     * The permission cache is reset first: a fresh migration drops the
     * tables without firing the model events the package uses to keep its
     * cache in sync.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionCatalog::names() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Role::findOrCreate(Role::ADMINISTRATOR, 'web')->syncPermissions(PermissionCatalog::names());
        Role::findOrCreate('User', 'web')->syncPermissions(['files.view']);
        Role::findOrCreate(Role::CUSTOMER, 'web')->syncPermissions(PermissionCatalog::namesInGroups(self::CUSTOMER_GROUPS));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
