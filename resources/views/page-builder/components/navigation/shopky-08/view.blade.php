<div class="overflow-x-clip">
    <nav class="relative shadow-lg">
        <div class="pb-container">
            <div class="flex items-center justify-between">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-18 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['image'])
                <div class="hidden lg:block absolute transform left-1/2 -translate-x-1/2">
                    <span class="inline-block">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-18 w-full'])
                    </span>
                </div>
                @endif
                @if ($elements['menu'])
                <div class="hidden lg:flex gap-10">
                    @foreach ($pb->menu($data['menu']) as $link)
                    @continue (! $link['show_desktop'])
                    <a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link group" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                    @endforeach
                    </div>
                @endif
            @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
        </div>
    </nav>
</div>
