<div class="overflow-x-clip">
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
                <div>
                    <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="px-4 pb-4 mt-12 md:mt-24">
            <div class="pb-card py-12 md:py-16 bg-(--b-heading)/10">
                <div class="pb-container">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
                            <div class="max-w-lg lg:pt-14">
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <h1 class="mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h1>
                                @endif
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <p class="mb-10">{{ $data['extra_text_2'] }}</p>
                                @endif
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-20'])
                                <div>
                                </div>
                            </div>
                        </div>
                        @if ($elements['images'] && filled($data['images']))
                        <div class="w-full md:w-1/2 px-4">
                            <div class="md:w-116 md:h-116 md:ml-auto rounded-2xl overflow-hidden">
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
