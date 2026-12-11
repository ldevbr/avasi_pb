<div class="overflow-hidden overflow-x-clip">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto h-56 object-cover mb-32', 'placeholderClass' => 'mx-auto h-56 object-cover mb-32 w-full'])
    @endif
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <div class="flex flex-col items-start justify-between gap-8 h-full">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12 mb-24">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="tracking-tight text-(--b-heading) max-w-sm">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
            <div class="w-full lg:w-2/3 p-4">
                <div class="flex flex-wrap lg:justify-end gap-24">
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <div>
                        <p class="tracking-tight text-(--b-text) font-medium mb-6">{{ $item['text'] }}</p>
                        @if ($elements['menu'])
                        <ul class="flex flex-col gap-6">
                            @foreach ($pb->menu($data['menu']) as $link)
                            <li>
                                <a href="{{ $link['href'] ?? '#' }}" class="tracking-tight text-(--b-heading) hover:text-(--b-accent) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                            </li>
                            @endforeach
                            </ul>
                        @endif
                    </div>
                    @endforeach
                    @endif
                    <div>
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <p class="tracking-tight text-(--b-text) font-medium mb-6">{{ $data['extra_text'] }}</p>
                        @endif
                        <ul class="flex flex-col gap-6">
                            <li>
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'tracking-tight text-(--b-heading) hover:text-(--b-accent) transition duration-200'])
                            </li>
                            @if ($elements['secondary_button'])
                            <li>
                                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'tracking-tight text-(--b-heading) hover:text-(--b-accent) transition duration-200'])
                            </li>
                            @endif
                            <li>
                                <div class="flex items-center flex-wrap gap-2">
                                    @if ($elements['link'])
                                    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'tracking-tight text-(--b-heading) hover:text-(--b-accent) transition duration-200'])
                                    @endif
                                    @if ($elements['note'] && filled($data['note']))
                                    <span class="inline-block px-2 py-1 rounded-full bg-(--b-accent)/10 tracking-tight text-(--b-text) text-xs font-semibold">{{ $data['note'] }}</span>
                                    @endif
                                </div>
                            </li>
                            @if ($elements['link_2'])
                            <li>
                                @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'tracking-tight text-(--b-heading) hover:text-(--b-accent) transition duration-200'])
                            </li>
                            @endif
                        </ul>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>
