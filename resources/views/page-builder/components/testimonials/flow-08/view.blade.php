<div class="overflow-hidden overflow-x-clip">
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
                <div class="mb-16 pb-16 border-b border-(--b-text)/25">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-4/12 lg:w-1/2 px-4 mb-10 md:mb-0">
                        </div>
                        <div class="w-full md:w-8/12 lg:w-1/2 px-4">
                            <div class="max-w-md lg:max-w-lg md:ml-auto">
                                <h4 class="text-3xl lg:text-4xl font-medium text-(--b-heading) mb-10">{{ $data['title'] }}</h4>
                                @if ($elements['subtitle'] && filled($data['subtitle']))
                                <span class="block text-xl font-medium text-(--b-heading)">{{ $data['subtitle'] }}</span>
                                @endif
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <span class="block text-lg text-(--b-heading) opacity-80">{{ $data['extra_text'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-16 pb-16 border-b border-(--b-text)/25">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-4/12 lg:w-1/2 px-4 mb-10 md:mb-0">
                        </div>
                        <div class="w-full md:w-8/12 lg:w-1/2 px-4">
                            <div class="max-w-md lg:max-w-lg md:ml-auto">
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <h4 class="text-3xl lg:text-4xl font-medium text-(--b-heading) mb-10">{{ $data['extra_text_2'] }}</h4>
                                @endif
                                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                <span class="block text-xl font-medium text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
                                @endif
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <span class="block text-lg text-(--b-heading) opacity-80">{{ $data['extra_text_4'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-16 pb-16 border-b border-(--b-text)/25">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-4/12 lg:w-1/2 px-4 mb-10 md:mb-0">
                        </div>
                        <div class="w-full md:w-8/12 lg:w-1/2 px-4">
                            <div class="max-w-md lg:max-w-lg md:ml-auto">
                                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                <h4 class="text-3xl lg:text-4xl font-medium text-(--b-heading) mb-10">{{ $data['extra_text_5'] }}</h4>
                                @endif
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <span class="block text-xl font-medium text-(--b-heading)">{{ $data['extra_text_6'] }}</span>
                                @endif
                                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                <span class="block text-lg text-(--b-heading) opacity-80">{{ $data['extra_text_7'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
