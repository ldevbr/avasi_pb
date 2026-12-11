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
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                            <div class="flex flex-col h-full max-w-sm sm:max-w-lg">
                                <h1 class="font-heading text-4xl sm:text-6xl text-(--b-button-text) mb-16">{{ $data['title'] }}</h1>
                                <div class="mt-auto">
                                    <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.75 10H15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10 4.75L15.25 10L10 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                                </div>
                            </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                            <div class="max-w-xl lg:max-w-none">
                                @foreach ($data['questions'] as $item)
                                <div class="mb-14">
                                    <h5 class="text-lg font-medium text-(--b-button-text) mb-4">{{ $item['question'] }}</h5>
                                    <p class="text-(--b-button-text)/80">{{ $item['answer'] }}</p>
                                </div>
                                @endforeach
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
