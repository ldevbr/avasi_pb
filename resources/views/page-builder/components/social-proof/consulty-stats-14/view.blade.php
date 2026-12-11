<div class="px-8 md:px-16 xl:px-32 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        @if ($elements['image'])
        <div class="w-full lg:w-1/3 p-4">
            <div class="relative">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover rounded-2xl', 'placeholderClass' => 'w-full h-full object-cover rounded-2xl'])
            </div>
        </div>
        @endif
        <div class="w-full lg:w-1/3 p-4">
            <div class="flex flex-col justify-between h-full gap-12">
                <div>
                    <h2 class="font-heading tracking-tight text-6xl font-medium text-center mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['items'] && filled($data['items']))
                    @foreach ($data['items'] as $item)
                    <p class="tracking-tight text-lg font-semibold text-center">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    </div>
                <div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h2 class="font-heading tracking-tight text-6xl font-medium text-center mb-4 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
                    @endif
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <p class="tracking-tight text-lg font-semibold text-center">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    </div>
                <div>
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="font-heading tracking-tight text-6xl font-medium text-center mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['items_3'] && filled($data['items_3']))
                    @foreach ($data['items_3'] as $item)
                    <p class="tracking-tight text-lg font-semibold text-center">{{ $item['text'] }}</p>
                    @endforeach
                    @endif
                    </div>
            </div>
        </div>
        @if ($elements['image_2'])
        <div class="w-full lg:w-1/3 p-4">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full object-cover rounded-2xl', 'placeholderClass' => 'w-full object-cover rounded-2xl aspect-[4/3]'])
        </div>
        @endif
    </div>
</div>
