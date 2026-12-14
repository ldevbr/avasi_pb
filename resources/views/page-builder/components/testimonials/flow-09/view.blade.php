<div class="overflow-hidden overflow-x-clip">
        <div class="pb-container">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                </svg>
                @if ($elements['badge'] && filled($data['badge']))
                <span class="pb-eyebrow inline-block ml-2 text-(--b-heading)">{{ $data['badge'] }}</span>
                @endif
            </div>
            <div class="border-t border-(--b-text)/25 pt-14">
                <div class="max-w-sm sm:max-w-md md:max-w-none mb-20">
                    <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
                </div>
                <div class="flex -mx-4 pb-16 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                    @foreach ($data['testimonials'] as $item)
                    <div class="shrink-0 w-full sm:w-100 xl:w-1/3 px-4 snap-start">
                        <div class="pb-card flex flex-col h-full p-10 bg-(--b-heading)/10 shadow-md">
                            <p class="pb-quote mb-10">{{ $item['quote'] }}</p>
                            <div class="mt-auto flex items-center">
                                <div class="ml-6">
                                    <span class="pb-heading block">{{ $item['name'] }}</span>
                                    <span class="block">{{ $item['role'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
                <div class="relative h-0.5 bg-(--b-surface)">
                </div>
            </div>
        </div>
    </div>
