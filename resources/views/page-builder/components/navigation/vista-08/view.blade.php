<div class="overflow-x-clip">
    <nav>
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between">
                <div class="flex item-center gap-8">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                    <div class="bg-(--b-background) w-px h-6"></div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-background) font-semibold">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <x-pb::button :pb="$pb" :button="$data['button']" class="hidden lg:flex items-center gap-2 text-(--b-background) hover:text-(--b-accent) transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
        </div>
    </nav>
</div>
