<div class="overflow-x-clip">
    <nav>
        <div class="pb-container">
            <div class="flex items-center justify-between">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['menu'])
                <div class="hidden lg:flex gap-2 p-1 rounded-full bg-(--b-heading)/10">
                    @foreach ($pb->menu($data['menu']) as $link)
                    @continue (! $link['show_desktop'])
                    <a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link px-3 py-2 rounded-full hover:bg-(--b-heading) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                    @endforeach
                    </div>
                @endif
                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link hidden lg:flex items-center gap-2 transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
        </div>
    </nav>
</div>
