<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-10">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
        </div>
        @if ($elements['menu'])
        <ul class="flex flex-wrap justify-center mb-10">
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-4 lg:mb-0 mr-6 md:mr-12"><a href="{{ $link['href'] ?? '#' }}" class="text-sm font-bold text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <ul class="flex items-center justify-center gap-8 mb-10">
            @foreach ($data['logos'] as $item)
            <li>
                <span class="inline-block">
                    @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
                </span>
            </li>
            @endforeach
            </ul>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="text-(--b-text) text-center text-sm">{{ $data['copyright'] }}</p>
        @endif
    </div>
</div>
