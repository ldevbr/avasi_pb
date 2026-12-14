<div class="overflow-hidden overflow-x-clip">
        <div>
            <nav class="mx-4">
                <div class="pb-container">
                    <div class="relative flex items-center justify-between">
                        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                        @else
                        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                        @endif
                        @if ($elements['menu'])
                        <ul class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden md:flex">
                            @foreach ($pb->menu($data['menu']) as $link)
                            @continue (! $link['show_desktop'])
                            <li class="mr-8"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-block" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                            @endforeach
                            </ul>
                        @endif
                        <div class="flex items-center justify-end">
                            <div class="hidden md:block">
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary pb-btn-sm group"><x-slot:after><span class="transform group-hover:translate-x-0.5 transition-transform duration-200"><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.75 10H15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10 4.75L15.25 10L10 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                            </div>
                    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'md:hidden'])
</div>
                </div>
            </nav>
        </div>
    </div>
