<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-2/3 p-4">
                <h1 class="pb-title text-(--b-heading) mb-6 max-w-lg md:max-w-2xl">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading)/70 max-w-xl">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            @if ($elements['stats'] && filled($data['stats']))
            <div class="w-full lg:w-1/3 p-4">
                @foreach ($data['stats'] as $item)
                <div class="flex flex-wrap items-center gap-6 mb-12">
                    <div class="bg-linear-to-t from-(--b-background) via-(--b-accent) to-(--b-accent) w-18 h-18 flex items-center justify-center rounded-full">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-8 w-full'])
                    </div>
                    <div>
                        <h3 class="pb-stat text-(--b-heading) mb-1">{{ $item['value'] }}</h3>
                        <p class="text-(--b-heading)">{{ $item['label'] }}</p>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
