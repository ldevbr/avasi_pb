<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="pb-container rounded-3xl p-8">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block text-(--b-accent) mb-4">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-title text-(--b-heading) mb-20">{{ $data['title'] }}</h1>
            @if ($elements['stats'] && filled($data['stats']))
            <div class="flex flex-wrap -m-4">
                @foreach ($data['stats'] as $item)
                <div class="w-full lg:w-1/2 p-4">
                    <div class="flex items-center gap-8">
                        <div class="pb-card bg-(--b-heading)/20 w-px h-32"></div>
                        <div>
                            <h2 class="pb-stat text-(--b-heading) mb-6">{{ $item['value'] }}</h2>
                            <p class="uppercase text-(--b-heading)/50">{{ $item['label'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
