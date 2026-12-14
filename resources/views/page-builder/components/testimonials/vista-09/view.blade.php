<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/3 xl:w-1/2 p-4">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-12 w-full aspect-[4/3] max-h-[40rem]'])
                @endif
                <div class="overflow-hidden">
                    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                        <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['testimonials'] as $item)
                        <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                            <h1 class="pb-quote text-(--b-heading) mb-12 max-w-lg">{{ $item['quote'] }}</h1>
                        </div>
                        @endforeach
                        </div>
                </div>
                <div class="flex flex-wrap gap-12">
                    @if ($elements['items'] && filled($data['items']))
                    <div class="overflow-hidden">
                        <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                            @foreach ($data['items'] as $item)
                            <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                                <div>
                                    <p class="pb-heading text-(--b-heading) mb-2">{{ $item['title'] }}</p>
                                    <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
                                </div>
                            </div>
                            @endforeach
                            </div>
                    </div>
                    @endif
                    <div class="flex items-center gap-6">
                    </div>
                </div>
            </div>
            @if ($elements['images'] && filled($data['images']))
            <div class="w-full lg:w-2/3 xl:w-1/2 p-4">
                <div class="overflow-x-auto">
                    <div class="flex lg:justify-end gap-3">
                        @foreach ($data['images'] as $item)
                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'pb-media w-full aspect-[4/3] max-h-[40rem]'])
                        @endforeach
                        </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
