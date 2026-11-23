---
paths:
  - 'app/Providers/Filament/PainelPanelProvider.php'
---

# Filament panel

## Panel configuration
`PainelPanelProvider` is the single panel (id `painel`, auth pages inside the panel). Register new Resources/Pages by discovery; do not list them manually. Navigation groups and labels come from translation keys (see `.ai/rules/i18n.md`), and any translation resolved here must be lazy (closures), never `__()` at boot.

## Branding and settings
Brand name, logo and colors come from system settings (`.ai/rules/settings.md`), not constants.
