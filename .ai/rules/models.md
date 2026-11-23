---
paths:
  - 'app/Models/**'
---

# Models

## Role/Permission are app subclasses of spatie/laravel-permission
`App\Models\Role` and `App\Models\Permission` extend the package classes only to attach `LogsActivity` (audit trail). `config/permission.php` points to them. Any file that hardcodes `use Spatie\Permission\Models\Role;` bypasses logging or breaks Filament utility injection when the record class differs from the type hint. Use `App\Models\{Role,Permission}` everywhere except seeders, which use the base classes on purpose so idempotent seeding does not spam the audit log.

## Authorization helpers called directly by Actions must include Administrator
`Gate::before` grants Administrator every Policy ability, but only for real Gate checks (`$user->can()`). A helper also called directly from an Action, Job or Command must include Administrator explicitly in its own condition.

## hasOne()->ofMany() with an extra constraint
The constraint closure is the SECOND argument: `ofMany(['created_at' => 'max'], fn ($q) => $q->where(...))`. There is no three-argument form.
