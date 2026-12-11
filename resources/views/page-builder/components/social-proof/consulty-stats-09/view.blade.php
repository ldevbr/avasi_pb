<div class="bg-center bg-no-repeat bg-cover overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="container mx-auto px-4 relative">
        <div class="relative max-w-6xl mx-auto">
            <div class="relative z-50 p-8">
                <div class="flex gap-6">
                    @if ($elements['badge'] && filled($data['badge']))
                    <p class="text-7xl font-medium tracking-tight">{{ $data['badge'] }}</p>
                    @endif
                    <div>
                        <h2 class="font-heading tracking-tight text-xl md:text-2xl font-medium mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="tracking-tight mb-6 lg:mb-24 max-w-md">{{ $data['subtitle'] }}</p>
                        @endif
                        <div class="flex flex-wrap gap-4 mb-12 lg:mb-0">
                            @if ($elements['image'])
                            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-14', 'placeholderClass' => 'h-14 w-full'])
                            @endif
                            @if ($elements['items'] && filled($data['items']))
                            <div>
                                @foreach ($data['items'] as $item)
                                <p class="tracking-tight text-lg font-semibold mb-1">{{ $item['text'] }}</p>
                                @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
