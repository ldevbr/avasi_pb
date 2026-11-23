---
paths:
  - 'config/**'
---

# Config

## Livewire's temp-upload cap is independent of any FileUpload ->maxSize()
Livewire's default `temporary_file_upload.rules` caps uploads at 12MB before a Filament field's `->maxSize()` runs. Mobile camera photos routinely exceed that. Keep `config/livewire.php` at or above the largest per-feature limit and match Sail's `upload_max_filesize`/`post_max_size`.

## Never call env() outside config files
Read configuration through `config()`. Values editable at runtime live in `SystemSettings` (see `.ai/rules/settings.md`).
