---
paths:
  - 'tests/**'
---

# Tests

* PHPUnit, mostly feature tests. Run via `vendor/bin/sail artisan test --compact --filter=...`.
* Storage: `Storage::fake('s3')` and `Storage::fake('s3-public')`; never hit RustFS in tests.
* `UploadedFile::fake()->create()` has no real magic bytes (sniffed as empty). Use `createWithContent()` with genuine bytes (e.g. a minimal `%PDF-1.4 ... %%EOF`, or GD-generated PNG) when real MIME detection matters.
* `travelTo()` is not reset by Laravel's TestCase: call `Carbon::setTestNow();` in `tearDown()` of any class that uses it.
* Use `$this->withoutDefer()` when code under test uses `Illuminate\Support\defer`.
* `TranslationParityTest` must stay green: every key in pt_BR exists in en and es.
* Every new permission needs an entry in `PermissionCatalog`; the catalog-versus-seeder test enforces it.
