<div class="p-4 overflow-x-clip">
        <div class="px-4 sm:px-8 rounded-3xl">
            <div class="container mx-auto px-4">
                <div class="flex mb-4 items-center">
                    <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                    </svg>
                    @if ($elements['badge'] && filled($data['badge']))
                    <span class="inline-block ml-2 text-sm font-medium text-(--b-button-text)">{{ $data['badge'] }}</span>
                    @endif
                </div>
                <div class="border-t border-(--b-button-text)/20 pt-16">
                    <div class="max-w-md mx-auto md:max-w-none">
                        <div class="flex flex-wrap items-center -mx-4">
                            <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
                                <div class="max-w-lg mx-auto md:mr-0 overflow-hidden">
                                    <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                                        <div class="shrink-0 px-4 w-full snap-start">
                                            <h4 class="text-3xl lg:text-4xl font-medium text-(--b-button-text) mb-10">{{ $data['title'] }}</h4>
                                            @if ($elements['subtitle'] && filled($data['subtitle']))
                                            <span class="block text-xl font-medium text-(--b-button-text)">{{ $data['subtitle'] }}</span>
                                            @endif
                                            @if ($elements['extra_text'] && filled($data['extra_text']))
                                            <span class="block mb-12 lg:mb-32 text-lg text-(--b-button-text)/80">{{ $data['extra_text'] }}</span>
                                            @endif
                                        </div>
                                        <div class="shrink-0 px-4 w-full snap-start">
                                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                            <h4 class="text-3xl lg:text-4xl font-medium text-(--b-button-text) mb-10">{{ $data['extra_text_2'] }}</h4>
                                            @endif
                                            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                            <span class="block text-xl font-medium text-(--b-button-text)">{{ $data['extra_text_3'] }}</span>
                                            @endif
                                            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                            <span class="block mb-12 lg:mb-32 text-lg text-(--b-button-text)/80">{{ $data['extra_text_4'] }}</span>
                                            @endif
                                        </div>
                                        <div class="shrink-0 px-4 w-full snap-start">
                                            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                            <h4 class="text-3xl lg:text-4xl font-medium text-(--b-button-text) mb-10">{{ $data['extra_text_5'] }}</h4>
                                            @endif
                                            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                            <span class="block text-xl font-medium text-(--b-button-text)">{{ $data['extra_text_6'] }}</span>
                                            @endif
                                            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                            <span class="block mb-12 lg:mb-32 text-lg text-(--b-button-text)/80">{{ $data['extra_text_7'] }}</span>
                                            @endif
                                        </div>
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
    </div>
