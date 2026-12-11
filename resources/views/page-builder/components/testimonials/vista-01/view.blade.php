<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="mb-6 uppercase text-(--b-accent) text-xs text-center tracking-widest">{{ $data['badge'] }}</p>
        @endif
        <h1 class="font-heading text-(--b-heading) text-center text-3xl md:text-5xl font-bold mb-20">{{ $data['title'] }}</h1>
        <div class="relative max-w-3xl mx-auto mb-24">
            <div class="relative z-50 rounded-3xl bg-(--b-accent) py-10 pl-12 pr-20">
                <div class="absolute right-8 -bottom-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="44" height="33" viewbox="0 0 44 33" fill="none">
                        <path d="M26.7544 29.8238C24.3526 32.9439 19.6474 32.9439 17.2456 29.8238L1.72343 9.65996C-1.31375 5.71454 1.49884 -4.5898e-06 6.47787 -4.15452e-06L37.5221 -1.44054e-06C42.5012 -1.00526e-06 45.3138 5.71455 42.2766 9.65996L26.7544 29.8238Z" fill="currentColor"></path>
                    </svg>
                </div>
                @foreach ($data['testimonials'] as $item)
                <h2 class="text-(--b-button-text) text-3xl md:text-4xl font-medium">{{ $item['quote'] }}</h2>
                @endforeach
                </div>
        </div>
        <div class="flex justify-center gap-2">
        </div>
    </div>
</div>
