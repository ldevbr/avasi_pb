<div class="overflow-x-clip">
    <nav>
        <div class="pb-container">
            <div class="flex items-center justify-between">
                <div class="flex gap-8">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6 w-auto max-w-44 object-contain">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                    <div class="bg-(--b-heading) w-px h-6 text-(--b-background)"></div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-heading)">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link hidden lg:flex items-center gap-2 transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
        </div>
    </nav>
</div>
