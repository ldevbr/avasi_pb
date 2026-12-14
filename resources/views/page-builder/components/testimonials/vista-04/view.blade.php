<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="max-w-3xl mx-auto">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto mb-10 w-full aspect-[4/3] max-h-[40rem]'])
            @endif
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['testimonials'] as $item)
                    <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                        <h1 class="pb-quote text-center text-(--b-heading) mb-10 max-w-md md:max-w-3xl mx-auto">{{ $item['quote'] }}</h1>
                    </div>
                    @endforeach
                    </div>
            </div>
            <div class="w-px h-20 mx-auto bg-(--b-background)/20 mb-6"></div>
            <div class="flex justify-between gap-4 mb-8 sm:mb-0">
                <div class="hidden sm:block">
                    <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                        <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M15.75 19.5L8.25 12L15.75 4.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </span>
                </div>
                @if ($elements['items'] && filled($data['items']))
                <div class="overflow-hidden">
                    <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['items'] as $item)
                        <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                            <div class="rounded-full mx-auto bg-(--b-background)/10 py-2 pl-2 pr-8 flex gap-4 w-60">
                                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-12 w-full'])
                                <div>
                                    <p class="pb-heading text-(--b-heading)">{{ $item['title'] }}</p>
                                    <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
                @endif
                <div class="hidden sm:block">
                    <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                        <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                <path d="M8.25 4.5L15.75 12L8.25 19.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </span>
                </div>
            </div>
            <div class="flex sm:hidden justify-center gap-4">
                <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                    <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M15.75 19.5L8.25 12L15.75 4.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </span>
                <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                    <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path d="M8.25 4.5L15.75 12L8.25 19.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </span>
            </div>
        </div>
    </div>
</div>
