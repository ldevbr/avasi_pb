<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4 mb-24">
            <div class="w-full lg:w-1/4 p-4">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="w-full lg:w-3/4 p-4">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['items'] as $item)
                    <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                        <p class="font-bold mb-6">{{ $item['text'] }}</p>
                        @if ($elements['menu'])
                        <ul>
                            @foreach ($pb->menu($data['menu']) as $link)
                            <li class="mb-3"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text) text-sm transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                            @endforeach
                            </ul>
                        @endif
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="text-center text-(--b-text) text-sm">{{ $data['copyright'] }}</p>
        @endif
    </div>
</div>
