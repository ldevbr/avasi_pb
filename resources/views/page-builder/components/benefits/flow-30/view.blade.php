<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                </svg>
                @if ($elements['badge'] && filled($data['badge']))
                <span class="inline-block ml-2 text-sm font-medium text-(--b-accent)">{{ $data['badge'] }}</span>
                @endif
            </div>
            <div class="border-t pt-16">
                <div>
                    <h1 class="font-heading text-4xl sm:text-5xl md:text-6xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="px-4 pb-4 mt-12 md:mt-24">
            <div class="py-12 md:py-16 bg-(--b-accent) rounded-3xl">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
                            <div class="max-w-lg lg:pt-14">
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <h1 class="font-heading text-4xl sm:text-5xl text-(--b-button-text) mb-6">{{ $data['extra_text'] }}</h1>
                                @endif
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <p class="text-lg text-(--b-button-text) opacity-80 mb-10">{{ $data['extra_text_2'] }}</p>
                                @endif
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex mb-20 py-4 px-6 items-center justify-center text-lg font-medium border'])
                                <div>
                                </div>
                            </div>
                        </div>
                        @if ($elements['images'] && filled($data['images']))
                        <div class="w-full md:w-1/2 px-4">
                            <div class="md:w-116 md:h-116 md:ml-auto rounded-2xl overflow-hidden">
                                <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                                    @foreach ($data['images'] as $item)
                                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block shrink-0 w-full px-4 snap-start', 'placeholderClass' => 'block shrink-0 w-full px-4 snap-start aspect-[4/3]'])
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
