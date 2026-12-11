<div class="relative bg-no-repeat bg-cover overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative z-10">
        <div class="container mx-auto mt-12">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="text-(--b-heading)/60 text-sm text-center mb-2">{{ $data['badge'] }}</p>
            @endif
            <h1 class="text-center text-(--b-heading) text-5xl lg:text-6xl font-bold max-w-sm lg:max-w-lg mx-auto mb-32">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
            @if ($elements['items'] && filled($data['items']))
            <div class="flex flex-wrap justify-center -m-4">
                @foreach ($data['items'] as $item)
                <div class="w-full lg:w-1/3 p-4">
                    <div class="flex items-center">
                        <span class="mr-5">
                            <svg width="80" height="80" viewbox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="39.598" y="0.707107" width="55" height="55" transform="rotate(45 39.598 0.707107)" stroke="currentColor"></rect>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M30.9313 42.2646H39.4108L36.9512 52.1029C36.7735 52.8139 37.7061 53.2494 38.1371 52.6567L48.8038 37.9901C49.1243 37.5494 48.8095 36.9313 48.2646 36.9313H39.7852L42.2447 27.093C42.4225 26.3821 41.4898 25.9465 41.0588 26.5392L30.3922 41.2058C30.0717 41.6465 30.3865 42.2646 30.9313 42.2646ZM32.2405 40.9313L40.119 30.0983L38.2846 37.4363C38.1794 37.857 38.4976 38.2646 38.9313 38.2646H46.9555L39.0769 49.0976L40.9114 41.7596C41.0166 41.3389 40.6984 40.9313 40.2646 40.9313H32.2405Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        <div>
                            <h5 class="text-(--b-heading) text-2xl font-bold mb-3">{{ $item['title'] }}</h5>
                            <p class="text-(--b-text)">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
