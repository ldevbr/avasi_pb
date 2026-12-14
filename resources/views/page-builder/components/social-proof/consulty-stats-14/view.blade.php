<div class="px-8 md:px-16 xl:px-32 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        @if ($elements['image'])
        <div class="w-full lg:w-1/3 p-4">
            <div class="relative">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full pb-media'])
            </div>
        </div>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-1/3 p-4">
            <div class="flex flex-col justify-between h-full gap-12">
                @foreach ($data['items'] as $item)
                <div>
                    <h2 class="pb-heading text-center mb-4 text-(--b-heading)">{{ $item['title'] }}</h2>
                    <p class="text-center">{{ $item['text'] }}</p>
                    <p class="text-(--b-text) text-center">{{ $item['extra_text'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
        @endif
        @if ($elements['image_2'])
        <div class="w-full lg:w-1/3 p-4">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full pb-media aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
    </div>
</div>
