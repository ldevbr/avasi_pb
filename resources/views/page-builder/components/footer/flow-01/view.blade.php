<div class="relative overflow-hidden overflow-x-clip">
        <div class="container px-4 mx-auto relative">
            <div class="flex flex-wrap mb-12 md:mb-24 xl:mb-40 -mx-4">
                <div class="w-full lg:w-2/12 xl:w-3/12 px-4 mb-16 lg:mb-0">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                </div>
                @if ($elements['items'] && filled($data['items']))
                <div class="w-full md:w-7/12 lg:w-7/12 xl:w-6/12 px-4 mb-16 lg:mb-0">
                    <div class="flex flex-wrap -mx-4">
                        @foreach ($data['items'] as $item)
                        <div class="w-1/2 sm:w-1/3 px-4 mb-8 sm:mb-0">
                            <h3 class="mb-6 font-bold text-(--b-heading)">{{ $item['text'] }}</h3>
                            @if ($elements['menu'])
                            <ul>
                                @foreach ($pb->menu($data['menu']) as $link)
                                <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-accent) font-medium" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                                @endforeach
                                </ul>
                            @endif
                        </div>
                        @endforeach
                        </div>
                </div>
                @endif
                @if ($elements['menu_4'])
                <div class="w-full md:w-5/12 lg:w-3/12 xl:w-3/12 px-4">
                    <div class="flex flex-col w-full md:items-end">
                        <div>
                            @foreach ($pb->menu($data['menu_4']) as $link)
                            <a href="{{ $link['href'] ?? '#' }}" class="group flex mb-4 items-center" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                            @endforeach
                            </div>
                    </div>
                </div>
                @endif
            </div>
            @if ($elements['copyright'] && filled($data['copyright']))
            <div class="md:text-right">
                <p class="text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
            </div>
            @endif
        </div>
    </div>
