<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/3 xl:w-1/2 p-4">
                @if ($elements['image'])
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-12 w-full', 'placeholderClass' => 'mb-12 w-full aspect-[4/3]'])
                @endif
                <div class="overflow-hidden">
                    <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                            <h1 class="font-heading text-(--b-heading) text-3xl font-medium mb-12 max-w-lg">{{ $data['title'] }}</h1>
                        </div>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                            <h1 class="font-heading text-(--b-heading) text-3xl font-medium mb-12 max-w-lg">{{ $data['subtitle'] }}</h1>
                        </div>
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                            <h1 class="font-heading text-(--b-heading) text-3xl font-medium mb-12 max-w-lg">{{ $data['extra_text'] }}</h1>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="flex flex-wrap gap-12">
                    @if ($elements['items'] && filled($data['items']))
                    <div class="overflow-hidden">
                        <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                            @foreach ($data['items'] as $item)
                            <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                                <div>
                                    <p class="text-(--b-heading) font-bold mb-2">{{ $item['title'] }}</p>
                                    <p class="text-(--b-text) text-sm">{{ $item['text'] }}</p>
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
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'rounded-3xl object-cover w-full', 'placeholderClass' => 'rounded-3xl object-cover w-full aspect-[4/3]'])
                        @endforeach
                        </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
