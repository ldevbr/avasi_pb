<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="text-center mb-20">
                <h2 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h2>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            @if ($elements['items'] && filled($data['items']))
            <div class="max-w-md mx-auto lg:max-w-none">
                <div class="flex flex-wrap -mx-4">
                    @foreach ($data['items'] as $item)
                    <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
                        <div class="pb-card h-full py-10 px-5 sm:px-10 bg-(--b-heading) shadow-md text-(--b-background)">
                            <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="currentColor"></path>
                                <rect x="23" y="8" width="2" height="12" rx="1" fill="currentColor"></rect>
                                <rect x="23" y="28" width="2" height="12" rx="1" fill="currentColor"></rect>
                                <rect x="34.6066" y="11.9792" width="2" height="12" rx="1" transform="rotate(45 34.6066 11.9792)" fill="currentColor"></rect>
                                <rect x="20.4645" y="26.1213" width="2" height="12" rx="1" transform="rotate(45 20.4645 26.1213)" fill="currentColor"></rect>
                                <rect x="28" y="25" width="2" height="12" rx="1" transform="rotate(-90 28 25)" fill="currentColor"></rect>
                                <rect x="8" y="25" width="2" height="12" rx="1" transform="rotate(-90 8 25)" fill="currentColor"></rect>
                                <rect x="26.1213" y="27.5356" width="2" height="12" rx="1" transform="rotate(-45 26.1213 27.5356)" fill="currentColor"></rect>
                                <rect x="11.9792" y="13.3936" width="2" height="12" rx="1" transform="rotate(-45 11.9792 13.3936)" fill="currentColor"></rect>
                            </svg>
                            <h5 class="pb-heading mt-6 mb-4 text-(--b-background)">{{ $item['title'] }}</h5>
                            <span class="block mb-6">{{ $item['text'] }}</span>
                            <p class="text-(--b-background)">{{ $item['extra_text'] }}</p>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
            @endif
        </div>
    </div>
