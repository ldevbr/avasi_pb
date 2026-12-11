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
                <div class="max-w-xl">
                    <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl mb-20 text-(--b-heading)">{{ $data['title'] }}</h2>
                </div>
                <div>
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 lg:mb-0">
                            <div class="h-full py-10 px-5 sm:px-10 bg-(--b-accent)/10 rounded-2xl">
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
                                @if ($elements['subtitle'] && filled($data['subtitle']))
                                <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl mt-6 mb-4 text-(--b-heading)">{{ $data['subtitle'] }}</h5>
                                @endif
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <span class="block mb-6 text-base lg:text-xl font-medium">{{ $data['extra_text'] }}</span>
                                @endif
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                                @endif
                            </div>
                        </div>
                        @if ($elements['stats'] && filled($data['stats']))
                        <div class="w-full md:w-1/2 px-4 mb-8 lg:mb-0">
                            <div class="flex flex-col h-full">
                                @foreach ($data['stats'] as $item)
                                <div class="flex flex-col justify-center h-full mb-8 py-8 px-5 sm:px-8 bg-(--b-accent)/10 rounded-2xl">
                                    <div class="flex">
                                        <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="currentColor"></path>
                                            <path d="M24 10.6667C20.6863 10.6667 18 13.353 18 16.6667C18 19.9805 20.6863 22.6667 24 22.6667C27.3137 22.6667 30 19.9805 30 16.6667C30 13.353 27.3137 10.6667 24 10.6667Z" fill="currentColor"></path>
                                            <path d="M24 24.0001C17.6563 24.0001 13.2222 28.6949 12.6725 34.542C12.6374 34.9156 12.7613 35.2868 13.014 35.5644C13.2667 35.8419 13.6246 36.0001 14 36.0001H34C34.3753 36.0001 34.7332 35.8419 34.9859 35.5644C35.2386 35.2868 35.3626 34.9156 35.3274 34.542C34.7778 28.6949 30.3437 24.0001 24 24.0001Z" fill="currentColor"></path>
                                        </svg>
                                        <div class="ml-7">
                                            <h5 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl mb-4 text-(--b-heading)">{{ $item['value'] }}</h5>
                                            <span class="block text-base lg:text-xl font-medium">{{ $item['label'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
