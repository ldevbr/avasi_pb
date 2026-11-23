{{--
    Extra horizontal scroll bar above Filament tables.

    Rendered by the server via TablesRenderHook::TOOLBAR_AFTER (registered in
    App\Providers\Filament\PainelPanelProvider), never injected by JavaScript:
    the node must exist in the HTML Livewire receives on every commit, or its
    morphing would drop the real table content container.

    `wire:ignore` keeps Livewire out of the inner content; the script in
    resources/js/filament/painel/table-scroll-sync.js only attaches scroll
    listeners to this node.
--}}
<div
    class="table-scroll-top"
    wire:ignore
    aria-hidden="true"
    tabindex="-1"
>
    <div class="table-scroll-top__spacer"></div>
</div>
