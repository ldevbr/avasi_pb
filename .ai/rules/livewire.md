---
paths:
  - 'app/Livewire/**'
---

# Livewire

## Table+form CRUD inside one Action modal uses a plain Livewire component with HasSchemas
For a single modal where editing switches the same form in place, build a `Livewire\Component implements HasSchemas` with `InteractsWithSchemas`, `form(Schema $schema)` returning `->statePath('data')`, `$this->form->fill()` in `mount()` and `$this->form->getState()` in `save()`. Render lists as a paginated Blade loop (`WithPagination`), not a Filament Table; track `editingId`; use `wire:confirm` for deletes. Cross-field rules must use the full state path (`after_or_equal:data.starts_at`) or they silently never fire.

## Notifications
`Filament\Notifications\Notification::make()->send()` works from a plain component.
