---
paths:
  - 'app/Filament/Resources/**'
---

# Resources

* Each Resource splits form, table and infolist into `Schemas/` and `Tables/` classes when non-trivial, following the existing Users/Roles resources.
* Gate every resource with a Policy and a permission from `PermissionCatalog` (see `.ai/rules/permissions.md`).
* Deletion of records that others depend on goes through `App\Filament\Concerns\BlocksUnsafeDeletion`.
* Write operations call Actions; no business rules inside `mutateFormDataBeforeSave` beyond data shaping.
* Labels via translation keys; model label and plural in the resource.
