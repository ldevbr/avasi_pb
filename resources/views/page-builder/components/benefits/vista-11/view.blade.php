<div class="overflow-x-clip">
    <div class="pb-container">
        @foreach ($data['benefits'] as $item)
        <p class="pb-heading uppercase text-center text-(--b-accent) mb-4">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="pb-title text-(--b-heading) text-center mb-4">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                <div class="pb-card bg-(--b-accent) p-6 h-full">
                    <div class="rounded-full border border-(--b-accent) w-10 h-10 flex items-center justify-center mb-4">
                        <div class="bg-(--b-accent) w-8 h-8 rounded-full border border-(--b-text)/10 flex items-center justify-center">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-4 w-full'])
                        </div>
                    </div>
                    <p class="pb-heading text-(--b-heading) mb-1">{{ $item['title'] }}</p>
                    <p class="text-sm text-(--b-heading)/70 max-w-xs">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
