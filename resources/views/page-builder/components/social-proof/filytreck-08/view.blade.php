<div class="relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full select-none object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative container mx-auto px-4">
        <h2 class="mb-16 font-heading text-4xl font-medium text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-wrap justify-center -m-4">
                @foreach ($data['items'] as $item)
                <div class="w-auto p-4">
                    <div class="p-2 pr-6 bg-(--b-heading)/5 rounded-xl">
                        <div class="flex flex-wrap items-center -m-3">
                            <div class="w-auto p-3">
                                <div class="flex justify-center items-center w-12 h-12 bg-(--b-heading)/10 rounded-xl">
                                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-9', 'placeholderClass' => 'h-9 w-full'])
                                </div>
                            </div>
                            <div class="w-auto p-3">
                                <span class="text-lg font-medium text-(--b-background)/50">{{ $item['text'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
        @endif
    </div>
</div>
