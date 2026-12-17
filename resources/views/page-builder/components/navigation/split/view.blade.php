@php($items = $elements['menu'] ? $pb->menu($data['menu']) : [])
<div class="pb-container relative grid grid-cols-[1fr_auto_1fr] items-center gap-6">
    <div class="flex items-center">
        @if ($items !== [])
            @include('page-builder.partials.nav-links', ['items' => $items, 'label' => $data['brand'], 'class' => 'hidden items-center gap-6 md:flex'])
            @include('page-builder.partials.nav-toggle', ['menu' => $data['menu'], 'button' => $elements['button'] ? $data['button'] : null, 'class' => 'md:hidden'])
        @endif
    </div>
    <div class="justify-self-center">
        @include('page-builder.partials.brand')
    </div>
    <div class="flex items-center justify-end gap-3">
        @include('page-builder.partials.actions', ['class' => 'max-md:hidden', 'buttonClass' => 'pb-btn pb-btn-sm', 'secondaryClass' => 'pb-btn-secondary pb-btn-sm'])
        @if ($items === [] && $elements['button'])
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm md:hidden'])
        @endif
    </div>
</div>
