<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -mx-4">
                <div class="w-full sm:w-1/2 md:w-1/4 px-4 mb-10 md:mb-0">
                    <div class="text-center">
                        <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-(--b-heading) mb-4">{{ $data['title'] }}</h5>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <span class="text-base lg:text-lg text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</span>
                        @endif
                    </div>
                </div>
                <div class="w-full sm:w-1/2 md:w-1/4 px-4 mb-10 md:mb-0">
                    <div class="text-center">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-(--b-heading) mb-4">{{ $data['extra_text'] }}</h5>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <span class="text-base lg:text-lg text-(--b-heading) opacity-80">{{ $data['extra_text_2'] }}</span>
                        @endif
                    </div>
                </div>
                <div class="w-full sm:w-1/2 md:w-1/4 px-4 mb-10 sm:mb-0">
                    <div class="text-center">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-(--b-heading) mb-4">{{ $data['extra_text_3'] }}</h5>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <span class="text-base lg:text-lg text-(--b-heading) opacity-80">{{ $data['extra_text_4'] }}</span>
                        @endif
                    </div>
                </div>
                <div class="w-full sm:w-1/2 md:w-1/4 px-4">
                    <div class="text-center">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-(--b-heading) mb-4">{{ $data['extra_text_5'] }}</h5>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <span class="text-base lg:text-lg text-(--b-heading) opacity-80">{{ $data['extra_text_6'] }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
