<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="lg:max-w-md">
                    @if ($elements['image'])
                    <div class="mb-6 relative">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover h-full', 'placeholderClass' => 'w-full object-cover h-full'])
                    </div>
                    @endif
                    <div class="flex justify-center gap-2">
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="overflow-hidden">
                    <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        <div class="shrink-0 px-4 w-full snap-start">
                            <h2 class="font-heading text-4xl lg:text-5xl font-bold mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
                            @foreach ($data['testimonials'] as $item)
                            <p class="text-(--b-text) mb-8">{{ $item['quote'] }}</p>
                            @endforeach
                            </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['subtitle'] && filled($data['subtitle']))
                            <h2 class="font-heading text-4xl lg:text-5xl font-bold mb-4 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                            @endif
                            @if ($elements['items'] && filled($data['items']))
                            @foreach ($data['items'] as $item)
                            <p class="text-(--b-text) mb-8">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <h2 class="font-heading text-4xl lg:text-5xl font-bold mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                            @endif
                            @if ($elements['items_2'] && filled($data['items_2']))
                            @foreach ($data['items_2'] as $item)
                            <p class="text-(--b-text) mb-8">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            </div>
                        <div class="shrink-0 px-4 w-full snap-start">
                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                            <h2 class="font-heading text-4xl lg:text-5xl font-bold mb-4 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                            @endif
                            @if ($elements['items_3'] && filled($data['items_3']))
                            @foreach ($data['items_3'] as $item)
                            <p class="text-(--b-text) mb-8">{{ $item['text'] }}</p>
                            @endforeach
                            @endif
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
