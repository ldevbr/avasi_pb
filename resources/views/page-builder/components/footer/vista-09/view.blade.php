<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="pb-20 border-b border-(--b-text)/30 mb-10">
            <div class="flex flex-wrap justify-between -m-4">
                <div class="w-full lg:w-1/6 p-4">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-16">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                </div>
                @if ($elements['menu'])
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        @foreach ($pb->menu($data['menu']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-background) text-xl transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                </div>
                @endif
                @if ($elements['menu_2'])
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        @foreach ($pb->menu($data['menu_2']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-background) text-xl transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                </div>
                @endif
                @if ($elements['menu_3'])
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        @foreach ($pb->menu($data['menu_3']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-background) text-xl transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                </div>
                @endif
                @if ($elements['menu_4'])
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        @foreach ($pb->menu($data['menu_4']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="text-(--b-background) text-xl transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                </div>
                @endif
            </div>
        </div>
        <div class="flex justify-between items-center flex-wrap gap-6">
            @if ($elements['copyright'] && filled($data['copyright']))
            <p class="text-(--b-background)">{{ $data['copyright'] }}</p>
            @endif
            @if ($elements['logos'] && filled($data['logos']))
            <div class="flex flex-wrap gap-6">
                @foreach ($data['logos'] as $item)
                <span>
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
                </span>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
