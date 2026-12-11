<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading tracking-tight text-center text-4xl font-medium max-w-3xl mx-auto mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/3 p-4">
                <div class="relative bg-(--b-heading) p-10 rounded-xl text-(--b-background)">
                    <h2 class="font-heading tracking-tight text-(--b-accent) text-7xl font-medium mb-10">{{ $item['value'] }}</h2>
                    <p class="text-(--b-background) tracking-tight text-xl font-semibold mb-2">{{ $item['label'] }}</p>
                    <p class="text-(--b-background) tracking-tight text-sm max-w-xs">{{ $item['extra_text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
