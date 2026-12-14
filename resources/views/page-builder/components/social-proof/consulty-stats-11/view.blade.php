<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-title text-center max-w-3xl mx-auto mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/3 p-4">
                <div class="pb-card relative bg-(--b-heading) p-10 text-(--b-background)">
                    <h2 class="pb-stat text-(--b-accent) mb-10">{{ $item['value'] }}</h2>
                    <p class="text-(--b-background) mb-2">{{ $item['label'] }}</p>
                    <p class="text-sm text-(--b-background) max-w-xs">{{ $item['extra_text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
