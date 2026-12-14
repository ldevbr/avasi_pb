<div class="relative from-(--b-accent) via-(--b-accent) to-(--b-heading) overflow-x-clip">
    <div class="pb-container">
        <div class="flex items-center flex-wrap justify-between gap-8">
            @if ($elements['menu'])
            <ul class="flex flex-wrap gap-6">
                @foreach ($pb->menu($data['menu']) as $link)
                <li>
                    <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                </li>
                @endforeach
                </ul>
            @endif
            @if ($elements['logos'] && filled($data['logos']))
            <div class="flex flex-wrap gap-6">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @foreach ($data['logos'] as $item)
                <span>
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
                </span>
                @endforeach
                </div>
            @endif
        </div>
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'absolute bottom-0 left-0 z-30 w-full aspect-[4/3] max-h-[40rem]'])
    @endif
    @if ($elements['copyright'] && filled($data['copyright']))
    <div class="absolute bottom-12 left-1/2 z-50 transform -translate-x-1/2">
        <p class="text-sm text-(--b-heading) text-center">{{ $data['copyright'] }}</p>
    </div>
    @endif
</div>
