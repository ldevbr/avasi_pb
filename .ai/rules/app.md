---
paths:
  - 'app/**/*.php'
---

# App

## Call Illuminate\Support\defer, never the bare global defer()
The Sail image loads the Swoole extension, which defines its own global `defer(callable $callback)`. A bare `defer(fn, always: true)` in app code resolves to Swoole's and throws, or silently never runs outside a coroutine. Always `use function Illuminate\Support\defer;` (see `App\Jobs\SendWebPushNotification`). In tests, `$this->withoutDefer()` runs deferred callbacks immediately.

## Business logic lives in Actions
Resources, Pages and Livewire components only collect input and call an Action in `app/Actions`. Actions are invokable or single-purpose classes and authorize/validate their own preconditions when called outside Gate/Policy.
