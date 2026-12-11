<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewbox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="currentColor"></circle>
                </svg>
                @if ($elements['badge'] && filled($data['badge']))
                <span class="inline-block ml-2 text-sm font-medium text-(--b-heading)">{{ $data['badge'] }}</span>
                @endif
            </div>
            <div class="border-t border-(--b-text)/25 pt-14">
                <div>
                    <h1 class="font-heading text-5xl sm:text-6xl text-(--b-heading) mb-24">{{ $data['title'] }}</h1>
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                            <div class="max-w-lg">
                                @if ($elements['subtitle'] && filled($data['subtitle']))
                                <h1 class="font-heading text-4xl sm:text-5xl text-(--b-heading) mb-6">{{ $data['subtitle'] }}</h1>
                                @endif
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <p class="text-lg text-(--b-heading) opacity-80 mb-10">{{ $data['extra_text'] }}</p>
                                @endif
                                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
                            </div>
                        </div>
                        @if ($elements['image'])
                        <div class="w-full lg:w-1/2 px-4">
                            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full lg:w-116 lg:h-116 lg:ml-auto', 'placeholderClass' => 'block w-full lg:w-116 lg:h-116 lg:ml-auto'])
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
