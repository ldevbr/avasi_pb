<div class="overflow-x-clip">
    <nav class="relative shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-18">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['image'])
                <div class="hidden lg:block absolute transform left-1/2 -translate-x-1/2">
                    <span class="inline-block">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-18', 'placeholderClass' => 'h-18 w-full'])
                    </span>
                </div>
                @endif
                @if ($elements['menu'])
                <div class="hidden lg:flex gap-10">
                    @foreach ($pb->menu($data['menu']) as $link)
                    @continue (! $link['show_desktop'])
                    <a href="{{ $link['href'] ?? '#' }}" class="group" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>
    </nav>
</div>
