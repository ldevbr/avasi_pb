<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto mb-10 w-full', 'placeholderClass' => 'mx-auto mb-10 w-full aspect-[4/3]'])
            @endif
            <div class="overflow-hidden">
                <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                        <h1 class="font-heading text-center text-(--b-heading) text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
                    </div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                        <h1 class="font-heading text-center text-(--b-heading) text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">{{ $data['subtitle'] }}</h1>
                    </div>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                        <h1 class="font-heading text-center text-(--b-heading) text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">{{ $data['extra_text'] }}</h1>
                    </div>
                    @endif
                </div>
            </div>
            <div class="w-px h-20 mx-auto bg-(--b-heading)/20 mb-6"></div>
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
                            <div class="rounded-full mx-auto bg-(--b-heading)/10 py-2 pl-2 pr-8 flex gap-4 w-60">
                                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-12', 'placeholderClass' => 'h-12 w-full'])
                                <div>
                                    <p class="text-(--b-background)/50 font-semibold">{{ $item['title'] }}</p>
                                    <p class="text-(--b-background)/70 text-sm">{{ $item['text'] }}</p>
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
