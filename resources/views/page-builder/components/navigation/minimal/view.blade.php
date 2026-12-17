@php($items = $elements['menu'] ? $pb->menu($data['menu']) : [])
<div class="pb-container relative flex items-center justify-between gap-6">
    @include('page-builder.partials.brand')
    <div class="flex items-center gap-3">
        @include('page-builder.partials.actions', ['buttonClass' => 'pb-btn pb-btn-sm', 'secondaryClass' => 'pb-btn-secondary pb-btn-sm max-md:hidden'])
        @if ($items !== [])
            @include('page-builder.partials.nav-toggle', ['menu' => $data['menu'], 'button' => null])
        @endif
    </div>
</div>
