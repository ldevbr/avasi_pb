---
paths:
  - 'app/Support/PermissionCatalog.php'
  - 'database/seeders/RoleAndPermissionSeeder.php'
  - 'app/Policies/**'
---

# Permissions

* New permissions are declared only in `App\Support\PermissionCatalog` and seeded by `RoleAndPermissionSeeder`; never create permissions ad hoc or in migrations.
* Add labels in `lang/*/permissions.php` for every new permission.
* Every Resource/Page/Action that is sensitive checks a permission; Policies delegate to the catalog's names.
* Administrator passes Gate checks via `Gate::before`; code that bypasses Gate must handle Administrator itself.
