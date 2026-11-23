---
paths:
  - 'app/Filament/Pages/**'
  - 'resources/views/filament/pages/**'
---

# Pages

* Custom pages declare `canAccess()` backed by a permission; do not rely on navigation visibility.
* Page state that persists (like system settings) is saved through an Action (e.g. `SaveSystemSettings`), not inline in the page.
* Titles, navigation labels and groups use translation keys, resolved lazily.
* Page Blade views live in `resources/views/filament/pages` and render Filament schema components rather than hand-written HTML where possible.
