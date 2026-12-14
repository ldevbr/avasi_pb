<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4 mb-24">
            <div class="w-full lg:w-1/4 p-4">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="w-full lg:w-3/4 p-4">
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['items'] as $item)
                    <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                        <p class="mb-6">{{ $item['text'] }}</p>
                        @if ($elements['menu'])
                        <ul>
                            @foreach ($pb->menu($data['menu']) as $link)
                            <li class="mb-3"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-text) hover:text-(--b-text) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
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
        <p class="text-sm text-center text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
    </div>
</div>
