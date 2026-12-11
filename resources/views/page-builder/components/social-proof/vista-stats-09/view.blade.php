<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h2 class="font-heading text-(--b-heading) text-center text-4xl font-bold mb-6">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-center text-(--b-heading)/70 mb-32">{{ $data['subtitle'] }}</p>
        @endif
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/3 p-4">
                <div class="flex flex-wrap lg:justify-center gap-6">
                    <div class="rounded-full border border-(--b-accent) w-20 h-20 flex items-center justify-center">
                        <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 w-14 h-14 flex items-center justify-center">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
                        </div>
                    </div>
                    <div>
                        <h2 class="text-(--b-heading) text-4xl md:text-5xl font-semibold mb-1">{{ $item['value'] }}</h2>
                        <p class="text-(--b-heading)/50 font-medium">{{ $item['label'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
