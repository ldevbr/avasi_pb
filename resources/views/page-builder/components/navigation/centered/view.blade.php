@php($items = $elements['menu'] ? $pb->menu($data['menu']) : [])
<div class="pb-container relative">
    <div class="flex items-center justify-between gap-6 md:justify-center">
        @include('page-builder.partials.brand', ['class' => 'font-heading text-2xl font-bold text-(--b-heading)', 'logoClass' => 'h-10 w-auto'])
        <div class="flex items-center gap-3 md:hidden">
            @if ($items !== [])
                @include('page-builder.partials.nav-toggle', ['menu' => $data['menu'], 'button' => $elements['button'] ? $data['button'] : null])
            @elseif ($elements['button'])
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm'])
            @endif
        </div>
    </div>
    @if ($items !== [] || $elements['button'] || $elements['secondary_button'])
        <div class="mt-4 hidden items-center justify-center gap-8 border-t border-(--b-text)/10 pt-4 md:flex">
            @if ($items !== [])
                @include('page-builder.partials.nav-links', ['items' => $items, 'label' => $data['brand'], 'class' => 'flex items-center gap-7'])
            @endif
            @include('page-builder.partials.actions', ['buttonClass' => 'pb-btn pb-btn-sm', 'secondaryClass' => 'pb-btn-secondary pb-btn-sm'])
        </div>
    @endif
</div>
