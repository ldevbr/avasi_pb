<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-14 mb-20">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap -m-4 mb-20">
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                <p class="tracking-tight font-semibold mb-7">{{ $item['text'] }}</p>
                @if ($elements['menu'])
                <ul class="flex flex-col gap-5">
                    @foreach ($pb->menu($data['menu']) as $link)
                    <li>
                        <a href="{{ $link['href'] ?? '#' }}" class="tracking-tight text-(--b-text) hover:text-(--b-accent) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                    </li>
                    @endforeach
                    </ul>
                @endif
            </div>
            @endforeach
            </div>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="tracking-tight text-(--b-text) text-sm">{{ $data['copyright'] }}</p>
        @endif
    </div>
</div>
