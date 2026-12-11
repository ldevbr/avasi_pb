<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="pb-10 border-b border-(--b-text)/20 mb-10">
            <div class="flex justify-center mb-12">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
            </div>
            <ul class="flex flex-wrap justify-center gap-6">
                <li>
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])
                </li>
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <li>
                    <span class="text-(--b-text)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                @endif
                @if ($elements['secondary_button'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])
                </li>
                @endif
                @if ($elements['link'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])
                </li>
                @endif
                @if ($elements['link_2'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])
                </li>
                @endif
                @if ($elements['link_3'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'text-(--b-text) hover:text-(--b-heading) transition duration-200'])
                </li>
                @endif
            </ul>
        </div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="text-center text-(--b-text) mb-12">{{ $data['copyright'] }}</p>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <div class="flex flex-wrap justify-center gap-4">
            @foreach ($data['logos'] as $item)
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6', 'placeholderClass' => 'h-6 h-8 w-28'])
            @endforeach
            </div>
        @endif
    </div>
</div>
