<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex items-center justify-between">
            <div class="w-auto">
                <div class="flex flex-wrap items-center">
                <div class="w-auto mr-14">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                </div>
                </div>
            </div>
            @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </div>
</div>
