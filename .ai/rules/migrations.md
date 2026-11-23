---
paths:
  - 'database/migrations/**'
---

# Migrations

## Required TIMESTAMP columns need an explicit default
`$table->timestamp('x')` without nullable/default gets ON UPDATE CURRENT_TIMESTAMP on a server with `explicit_defaults_for_timestamp=OFF`, so any update overwrites it with the database clock. Local MySQL 8.4 has it ON, so tests never catch it. Use `->useCurrent()` or `->nullable()`.

## Never edit a migration that already ran elsewhere
Add a new migration instead. Keep `down()` working.
