<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading tracking-tight text-5xl md:text-6xl font-medium mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="tracking-tight text-lg mb-16">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap -m-4">
            @foreach ($data['testimonials'] as $item)
            <div class="w-full lg:w-1/2 p-4">
                <div class="relative">
                    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
                    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover rounded-2xl" aria-hidden="true">
                    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
                    @endif
                    <div class="absolute bottom-6 left-6 right-6">
                        <div class="flex items-end justify-between flex-wrap gap-4">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="71" height="71" viewbox="0 0 71 71" fill="none">
                                    <circle cx="35.5" cy="35.5" r="35.5" fill="white"></circle>
                                    <path d="M33.2599 43.3375C31.9279 44.1701 30.2 43.2124 30.2 41.6415V30.3585C30.2 28.7876 31.9279 27.8299 33.2599 28.6625L42.2864 34.304C43.5397 35.0873 43.5397 36.9127 42.2864 37.696L33.2599 43.3375Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <div>
                                <p class="tracking-tight text-(--b-background) mb-2 max-w-sm">{{ $item['quote'] }}</p>
                                <p class="tracking-tight font-semibold text-(--b-background)">{{ $item['name'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
