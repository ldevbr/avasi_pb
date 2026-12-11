<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mb-20">
                <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl mb-20 text-(--b-heading)">{{ $data['title'] }}</h2>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="flex flex-wrap -mx-4">
                @foreach ($data['items'] as $item)
                <div class="w-full sm:w-1/3 px-4 mb-10 md:mb-0">
                    <div class="pt-8 border-t-2 border-(--b-text)/20">
                        <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl mb-4 text-(--b-heading)">{{ $item['title'] }}</h5>
                        <span class="text-base lg:text-lg text-(--b-text)">{{ $item['text'] }}</span>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
