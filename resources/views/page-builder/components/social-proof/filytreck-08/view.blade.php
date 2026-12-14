<div class="relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full select-none object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="pb-container relative">
        <h2 class="pb-title mb-16 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        <div class="pb-container">
            <div class="flex flex-wrap justify-center -m-4">
                @foreach ($data['items'] as $item)
                <div class="w-auto p-4">
                    <div class="pb-card p-2 pr-6 bg-(--b-heading)/5">
                        <div class="flex flex-wrap items-center -m-3">
                            <div class="w-auto p-3">
                                <div class="pb-card flex justify-center items-center w-12 h-12 bg-(--b-heading)/10">
                                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-9 w-full'])
                                </div>
                            </div>
                            <div class="w-auto p-3">
                                <span class="text-(--b-heading)">{{ $item['text'] }}</span>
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
