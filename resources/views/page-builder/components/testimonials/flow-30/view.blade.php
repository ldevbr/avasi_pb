<div class="p-4 overflow-x-clip">
        <div class="px-4 sm:px-8 rounded-3xl">
            <div class="pb-container">
                <div class="flex mb-4 items-center">
                    <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                    </svg>
                    @if ($elements['badge'] && filled($data['badge']))
                    <span class="pb-eyebrow inline-block ml-2 text-(--b-heading)">{{ $data['badge'] }}</span>
                    @endif
                </div>
                <div class="border-t border-(--b-text)/25 pt-16">
                    <div class="max-w-md mx-auto md:max-w-none">
                        <div class="flex flex-wrap items-center -mx-4">
                            <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
                                <div class="max-w-lg mx-auto md:mr-0 overflow-hidden">
                                    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                                        <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                                        @foreach ($data['testimonials'] as $item)
                                        <div class="shrink-0 px-4 w-full snap-start">
                                            <h4 class="pb-quote text-(--b-heading) mb-10">{{ $item['quote'] }}</h4>
                                            <span class="pb-heading block text-(--b-heading)">{{ $item['name'] }}</span>
                                            <span class="block mb-12 lg:mb-32 text-(--b-heading)">{{ $item['role'] }}</span>
                                        </div>
                                        @endforeach
                                        </div>
                                    <div>
                                    </div>
                                </div>
                            </div>
                            @if ($elements['images'] && filled($data['images']))
                            <div class="w-full md:w-1/2 px-4">
                                <div class="max-w-lg mx-auto md:mr-0 overflow-hidden">
                                    <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                                        @foreach ($data['images'] as $item)
                                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block shrink-0 w-full px-4 snap-start aspect-[4/3] max-h-[40rem]'])
                                        @endforeach
                                        </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
