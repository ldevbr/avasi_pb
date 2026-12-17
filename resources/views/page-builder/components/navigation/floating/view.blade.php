@php($items = $elements['menu'] ? $pb->menu($data['menu']) : [])
<div class="pb-container relative">
    <div class="flex items-center justify-between gap-6 rounded-full bg-(--b-surface) py-2.5 ps-6 pe-2.5 shadow-lg ring-1 ring-(--b-text)/10">
        @include('page-builder.partials.brand', ['logoClass' => 'h-8 w-auto'])
        @if ($items !== [])
            @include('page-builder.partials.nav-links', ['items' => $items, 'label' => $data['brand']])
        @endif
        <div class="flex items-center gap-2">
            @include('page-builder.partials.actions', ['class' => 'max-md:hidden', 'buttonClass' => 'pb-btn pb-btn-sm', 'secondaryClass' => 'pb-btn-secondary pb-btn-sm'])
            @if ($items !== [])
                @include('page-builder.partials.nav-toggle', ['menu' => $data['menu'], 'button' => $elements['button'] ? $data['button'] : null, 'class' => 'md:hidden'])
            @elseif ($elements['button'])
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm md:hidden'])
            @endif
        </div>
    </div>
</div>
