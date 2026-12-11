<div class="px-8 md:px-24 overflow-x-clip">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="tracking-tight text-(--b-text) font-medium mb-6">{{ $data['badge'] }}</p>
            @endif
            <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium max-w-xs md:max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-wrap lg:justify-end gap-6">
                @foreach ($data['items'] as $item)
                <div>
                    <div class="relative bg-(--b-surface) rounded-full w-20 mb-4">
                        <div class="absolute bottom-0 left-0 right-0">
                            <div class="bg-(--b-heading) rounded-full h-80 text-(--b-background)">
                                <p class="tracking-tight text-(--b-background) font-medium whitespace-nowrap transform -rotate-90 absolute bottom-20 left-1/2 -translate-x-1/2">{{ $item['title'] }}</p>
                            </div>
                        </div>
                    </div>
                    <p class="tracking-tight text-2xl font-medium text-center">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
        @endif
    </div>
</div>
