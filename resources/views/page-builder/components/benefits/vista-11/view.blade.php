<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @foreach ($data['benefits'] as $item)
        <p class="uppercase text-center text-(--b-accent) text-xs tracking-widest mb-4">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="font-heading text-(--b-heading) text-center text-4xl md:text-5xl font-bold mb-4">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-accent) rounded-3xl p-6 h-full">
                    <div class="rounded-full border border-(--b-accent) w-10 h-10 flex items-center justify-center mb-4">
                        <div class="bg-(--b-accent) w-8 h-8 rounded-full border border-(--b-text)/10 flex items-center justify-center">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-4', 'placeholderClass' => 'h-4 w-full'])
                        </div>
                    </div>
                    <p class="text-(--b-heading) text-lg font-bold mb-1">{{ $item['title'] }}</p>
                    <p class="text-(--b-heading)/70 text-sm max-w-xs">{{ $item['text'] }}</p>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
