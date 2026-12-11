<div class="relative overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex items-center flex-wrap gap-2 mb-32">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl md:text-6xl font-medium">{{ $data['subtitle'] }}</h1>
                    @endif
                    <span class="text-(--b-text) hover:text-(--b-heading) transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="93" height="93" viewbox="0 0 93 93" fill="none">
                            <path d="M36.7765 29.034L63.875 29.034M63.875 29.034L63.875 56.1325M63.875 29.034L29.0341 63.8749" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </div>
                <div class="flex flex-wrap justify-between gap-8">
                    @if ($elements['items'] && filled($data['items']))
                    <ul class="flex flex-col gap-4">
                        @foreach ($data['items'] as $item)
                        <li class="text-(--b-heading) tracking-tight">{{ $item['text'] }}</li>
                        @endforeach
                        </ul>
                    @endif
                    @if ($elements['menu'])
                    <ul class="flex flex-col gap-4">
                        @foreach ($pb->menu($data['menu']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-accent) transition duration-200 tracking-tight" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                    @endif
                </div>
            </div>
            @if ($elements['copyright'] && filled($data['copyright']))
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex flex-col lg:justify-end lg:items-end h-full">
                    <p class="tracking-tight text-(--b-text) text-sm">{{ $data['copyright'] }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
