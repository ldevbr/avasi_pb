---
paths:
  - 'app/Actions/*File*.php'
  - 'app/Models/FileEntry.php'
  - 'app/Support/MediaUrl.php'
  - 'app/Concerns/InteractsWithAttachments.php'
  - 'app/Filament/Forms/**'
  - 'app/Filament/Admin/Pages/Files*.php'
---

# Files

* Disks: `s3` (private, default) and `s3-public`. Private files are never exposed by a raw storage URL.
* Serve private files only through `App\Support\MediaUrl` and the signed route `media.show`. Inline viewing is allowed only for safe MIME types.
* Models that own attachments use `App\Concerns\InteractsWithAttachments`; forms use `App\Filament\Forms\AttachmentUpload`.
* File operations (upload, rename, move, trash, restore, force delete, create folder) go through the Actions in `app/Actions`.
* Blocked file types are decided by `App\Support\FileTypeRules`; do not duplicate the list.
* Switching to another S3 server is an `.env` change only; code must not reference RustFS.
