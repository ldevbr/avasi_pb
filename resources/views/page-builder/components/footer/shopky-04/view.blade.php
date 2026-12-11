<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
                @if ($elements['copyright'] && filled($data['copyright']))
                <p class="text-(--b-text) mb-6">{{ $data['copyright'] }}</p>
                @endif
                @if ($elements['logos'] && filled($data['logos']))
                <div class="flex flex-wrap gap-4">
                    @foreach ($data['logos'] as $item)
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6', 'placeholderClass' => 'h-6 h-8 w-28'])
                    @endforeach
                    </div>
                @endif
            </div>
            <div class="w-full lg:w-1/2 p-4">
                @if ($elements['items'] && filled($data['items']))
                <div class="border-b border-(--b-text)/20 pb-4 flex items-center flex-wrap gap-8 mb-8">
                    @foreach ($data['items'] as $item)
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M3 8L10.8906 13.2604C11.5624 13.7083 12.4376 13.7083 13.1094 13.2604L21 8M5 19H19C20.1046 19 21 18.1046 21 17V7C21 5.89543 20.1046 5 19 5H5C3.89543 5 3 5.89543 3 7V17C3 18.1046 3.89543 19 5 19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <h2 class="font-heading uppercase text-3xl text-(--b-heading)">{{ $item['text'] }}</h2>
                    </div>
                    @endforeach
                    </div>
                @endif
                @if ($elements['menu'])
                <ul class="flex flex-wrap gap-6">
                    @foreach ($pb->menu($data['menu']) as $link)
                    <li>
                        <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-heading) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                    </li>
                    @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
