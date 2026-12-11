<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="rounded-3xl p-8 max-w-6xl mx-auto">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block text-(--b-accent) text-xs mb-4 tracking-widest">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-(--b-heading) text-4xl font-semibold mb-20">{{ $data['title'] }}</h1>
            @if ($elements['stats'] && filled($data['stats']))
            <div class="flex flex-wrap -m-4">
                @foreach ($data['stats'] as $item)
                <div class="w-full lg:w-1/2 p-4">
                    <div class="flex items-center gap-8">
                        <div class="bg-(--b-heading)/20 rounded-xs w-px h-32"></div>
                        <div>
                            <h2 class="font-heading text-(--b-heading) text-5xl md:text-7xl font-semibold mb-6">{{ $item['value'] }}</h2>
                            <p class="uppercase text-(--b-heading)/50 text-lg font-medium">{{ $item['label'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
