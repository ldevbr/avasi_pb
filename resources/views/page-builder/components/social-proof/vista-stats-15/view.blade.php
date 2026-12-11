<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-2/3 p-4">
                <h1 class="font-heading text-(--b-heading) text-4xl md:text-5xl font-bold mb-6 max-w-lg md:max-w-2xl">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-(--b-heading)/70 text-lg max-w-xl">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            @if ($elements['stats'] && filled($data['stats']))
            <div class="w-full lg:w-1/3 p-4">
                @foreach ($data['stats'] as $item)
                <div class="flex flex-wrap items-center gap-6 mb-12">
                    <div class="bg-linear-to-t from-(--b-background) via-(--b-accent) to-(--b-accent) w-18 h-18 flex items-center justify-center rounded-full">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
                    </div>
                    <div>
                        <h3 class="font-heading text-(--b-heading) text-4xl font-semibold mb-1">{{ $item['value'] }}</h3>
                        <p class="text-(--b-heading) font-medium">{{ $item['label'] }}</p>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
