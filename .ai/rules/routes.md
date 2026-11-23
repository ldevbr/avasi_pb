---
paths:
  - 'routes/**'
---

# Routes

## Non-panel routes must not use the `auth` middleware alias
There is no top-level `login` route; the login lives inside the Filament panel. A plain route with `->middleware('auth')` throws `RouteNotFoundException: Route [login] not defined` for a guest. For controller routes outside the panel, skip `auth` and `abort_unless($request->user()?->can(...), 403)` in the controller. Signed routes such as `media.show` rely on signature validation.

## Livewire's ->layout() macro only works inside a Livewire render()
Calling `view(...)->layout(...)` from a route Closure silently does nothing. Render the content to a string, wrap in `HtmlString` and pass it as `slot` to the layout view.
