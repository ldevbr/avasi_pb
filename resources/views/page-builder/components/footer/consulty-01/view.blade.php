<div class="relative overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/6 p-4">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
            </div>
            <div class="w-full lg:w-7/12 p-4">
                <div class="flex flex-wrap lg:justify-center gap-12">
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <div>
                        <p class="tracking-tight font-medium mb-6">{{ $item['text'] }}</p>
                        @if ($elements['menu'])
                        <ul class="flex flex-col gap-6">
                            @foreach ($pb->menu($data['menu']) as $link)
                            <li>
                                <a href="{{ $link['href'] ?? '#' }}" class="tracking-tight text-(--b-text) hover:text-(--b-accent) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                            </li>
                            @endforeach
                            </ul>
                        @endif
                    </div>
                    @endforeach
                    @endif
                    <div>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="tracking-tight font-medium mb-6">{{ $data['subtitle'] }}</p>
                        @endif
                        <ul class="flex flex-col gap-6">
                            <li>
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'tracking-tight text-(--b-text) hover:text-(--b-accent) transition duration-200'])
                            </li>
                            @if ($elements['secondary_button'])
                            <li>
                                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'tracking-tight text-(--b-text) hover:text-(--b-accent) transition duration-200'])
                            </li>
                            @endif
                            <li>
                                <div class="flex items-center flex-wrap gap-2">
                                    @if ($elements['link'])
                                    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'tracking-tight text-(--b-text) hover:text-(--b-accent) transition duration-200'])
                                    @endif
                                    @if ($elements['note'] && filled($data['note']))
                                    <span class="inline-block bg-(--b-accent)/10 rounded-full px-2 py-1 text-xs font-semibold tracking-tight">{{ $data['note'] }}</span>
                                    @endif
                                </div>
                            </li>
                            @if ($elements['link_2'])
                            <li>
                                @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'tracking-tight text-(--b-text) hover:text-(--b-accent) transition duration-200'])
                            </li>
                            @endif
                        </ul>
                    </div>
                    </div>
            </div>
            @if ($elements['items_2'] && filled($data['items_2']))
            <div class="w-full lg:w-3/12 p-4">
                <div class="flex flex-col justify-between gap-8 h-full">
                    @foreach ($data['items_2'] as $item)
                    <p class="tracking-tight text-(--b-text) max-w-sm">{{ $item['text'] }}</p>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
    </div>
</div>
