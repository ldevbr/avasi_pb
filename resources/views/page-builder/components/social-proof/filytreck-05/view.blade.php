<div class="overflow-x-clip">
    <div class="pb-container">
        <h2 class="pb-title mb-16 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
        @if ($elements['items'] && filled($data['items']))
        <div class="pb-container">
            <div class="flex flex-wrap justify-center -m-8">
                @foreach ($data['items'] as $item)
                <div class="w-auto p-8">
                    <div class="flex flex-wrap items-center -m-2">
                        <div class="w-auto p-2">
                            <div class="pb-card flex justify-center items-center w-12 h-12 bg-(--b-background)">
                                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-9 w-full'])
                            </div>
                        </div>
                        <div class="w-auto p-2">
                            <span>{{ $item['text'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
        @endif
    </div>
</div>
