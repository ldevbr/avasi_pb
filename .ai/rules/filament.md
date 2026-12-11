---
paths:
  - 'app/Providers/Filament/*.php'
---

# Filament panel

## Panel configuration
Two panels on the panel host, sharing `Concerns\SharesPanelShell` (branding, auth, MFA, notifications, maintenance, middleware):
* `painel` (`/painel`, default): the customer panel. Discovers `app/Filament/{Resources,Pages}`.
* `admin` (`/admin`): the platform team (users, roles, permissions, audit, files, system, announcements sending, component review). Discovers `app/Filament/Admin/{Resources,Pages}`; only `User::isPlatformStaff()` gets in (Administrator or any permission of `PermissionCatalog::STAFF_GROUPS`).

Register new Resources/Pages by discovery in the folder of their panel; do not list them manually. The one exception is `AnnouncementResource`, listed in `admin` (sending) and discovered in `painel` (recipients read there). Navigation groups and labels come from translation keys (see `.ai/rules/i18n.md`), and any translation resolved here must be lazy (closures), never `__()` at boot.

## Branding and settings
Brand name, logo and colors come from system settings (`.ai/rules/settings.md`), not constants.
