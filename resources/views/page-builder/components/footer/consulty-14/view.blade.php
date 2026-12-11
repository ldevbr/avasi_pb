<div class="relative overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <div class="flex flex-col items-start justify-between gap-8 h-full">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-14">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                    @if ($elements['copyright'] && filled($data['copyright']))
                    <p class="tracking-tight text-(--b-text) text-sm">{{ $data['copyright'] }}</p>
                    @endif
                </div>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="w-full lg:w-2/3 p-4">
                <div class="flex flex-wrap justify-between gap-12">
                    @foreach ($data['items'] as $item)
                    <div>
                        <p class="tracking-tight font-medium mb-11">{{ $item['text'] }}</p>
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
            </div>
            @endif
        </div>
    </div>
    <div class="absolute right-5 bottom-5">
        <span class="bg-(--b-accent) rounded-lg w-12 h-12 flex items-center justify-center hover:bg-(--b-accent) focus:bg-(--b-accent) transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                <path d="M3.33331 6.66667L7.99998 2M7.99998 2L12.6666 6.66667M7.99998 2L7.99998 14" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
    </div>
</div>
