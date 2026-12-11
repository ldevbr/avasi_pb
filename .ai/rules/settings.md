---
paths:
  - 'app/Settings/**'
  - 'app/Support/SystemSettingsReader.php'
  - 'app/Http/Middleware/ApplySystemSettings.php'
  - 'app/Filament/Admin/Pages/ManageSystem.php'
---

# Settings

* Read system settings only through `App\Support\SystemSettingsReader`, which tolerates a missing table (fresh install, tests before migrate). Never instantiate `SystemSettings` directly in app code.
* Settings are applied per request by `ApplySystemSettings`; saving goes through `SaveSystemSettings`.
* New setting: add to `SystemSettings` with a settings migration, to the Sistema page, to the reader/middleware if it affects runtime config, and to the translations.
