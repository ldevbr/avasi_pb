<div class="overflow-x-clip">
    <div class="pb-12 border-b border-(--b-text)/20">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -m-4">
                <div class="w-full md:w-1/2 p-4">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text) mb-8">{{ $data['subtitle'] }}</p>
                    @endif
                    @if ($elements['menu'])
                    <ul class="flex flex-col gap-6">
                        @foreach ($pb->menu($data['menu']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="inline-block group" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                    @endif
                </div>
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <div class="w-full sm:w-1/2 md:w-1/4 p-4">
                    <h2 class="font-heading uppercase text-3xl mb-6 text-(--b-heading)">{{ $item['text'] }}</h2>
                    @if ($elements['menu_2'])
                    <ul class="flex flex-col gap-4">
                        @foreach ($pb->menu($data['menu_2']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="font-heading uppercase text-(--b-text) text-3xl hover:text-(--b-heading) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                    @endif
                </div>
                @endforeach
                @endif
                </div>
        </div>
    </div>
    <div class="pt-10">
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="text-(--b-text) text-center mb-4">{{ $data['copyright'] }}</p>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <div class="flex justify-center flex-wrap gap-4">
            @foreach ($data['logos'] as $item)
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6', 'placeholderClass' => 'h-6 h-8 w-28'])
            @endforeach
            </div>
        @endif
    </div>
</div>
