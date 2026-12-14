<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="max-w-2xl mx-auto text-center mb-14 md:mb-20">
                <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="flex md:flex-row flex-col mb-12 items-start md:items-center justify-center">
                <div>
                    <div class="flex justify-center items-center">
                        <div class="relative flex h-5 px-0.5 items-center justify-between transition duration-200 ease-linear rounded-full bg-(--b-heading) shadow-sm text-(--b-background)">
                            <span class="inline-block w-4 h-4 bg-(--b-heading) rounded-full text-(--b-background)"></span>
                            <span class="inline-block w-4 h-4 rounded-full"></span>
                        </div>
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <span class="ml-4 text-(--b-heading)">{{ $data['extra_text'] }}</span>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <span class="ml-4 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                        @endif
                    </div>
                </div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="text-sm inline-block mt-5 md:mt-0 md:ml-6 px-2 text-(--b-accent) bg-(--b-heading)/10 rounded-full">{{ $data['extra_text_3'] }}</span>
                @endif
            </div>
            <div class="max-w-sm mx-auto lg:max-w-none">
                <div class="flex flex-wrap -mx-4">
                    @foreach ($data['plans'] as $item)
                    <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
                        <div>
                            <div class="pb-card mb-10 p-8 shadow-md bg-(--b-heading) text-(--b-background)">
                                <svg width="56" height="56" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 8C0 3.58172 3.58172 0 8 0H48C52.4183 0 56 3.58172 56 8V48C56 52.4183 52.4183 56 48 56H8C3.58172 56 0 52.4183 0 48V8Z" fill="currentColor"></path>
                                    <path d="M23.3333 12.4445C22.7441 12.4445 22.2055 12.7773 21.942 13.3043L14.1642 28.8599C13.9231 29.3421 13.9489 29.9148 14.2323 30.3734C14.5158 30.832 15.0164 31.1111 15.5556 31.1111H21.341L18.7131 41.6227C18.5461 42.2907 18.8381 42.989 19.4309 43.3392C20.0237 43.6895 20.7762 43.6084 21.2807 43.1399L43.0585 22.9177C43.5272 22.4824 43.6817 21.8046 43.4479 21.2092C43.2141 20.6138 42.6397 20.2222 42 20.2222H35.4141L38.6672 14.8003C38.9555 14.3198 38.9631 13.7213 38.687 13.2336C38.4109 12.7459 37.8938 12.4445 37.3333 12.4445H23.3333Z" fill="white"></path>
                                    <mask maskunits="userSpaceOnUse" x="14" y="12" width="30" height="32">
                                    <path d="M23.3333 12.4445C22.7441 12.4445 22.2055 12.7773 21.942 13.3043L14.1642 28.8599C13.9231 29.3421 13.9489 29.9148 14.2323 30.3734C14.5158 30.832 15.0164 31.1111 15.5556 31.1111H21.341L18.7131 41.6227C18.5461 42.2907 18.8381 42.989 19.4309 43.3392C20.0237 43.6895 20.7762 43.6084 21.2807 43.1399L43.0585 22.9177C43.5272 22.4824 43.6817 21.8046 43.4479 21.2092C43.2141 20.6138 42.6397 20.2222 42 20.2222H35.4141L38.6672 14.8003C38.9555 14.3198 38.9631 13.7213 38.687 13.2336C38.4109 12.7459 37.8938 12.4445 37.3333 12.4445H23.3333Z" fill="currentColor"></path>
                                    </mask>
                                    <g mask="url(#mask0_210_186)">
                                    <rect x="9.33325" y="31.1111" width="35.7778" height="15.5556" fill="currentColor"></rect>
                                    </g>
                                </svg>
                                <span class="pb-heading block mt-8 mb-4 text-(--b-background)">{{ $item['name'] }}</span>
                                <div class="pb-price flex items-center mb-6 text-(--b-background)">{{ $item['price'] }}</div>
                                <p class="mb-8">{{ $item['text'] }}</p>
                                <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary group w-full text-(--b-background)"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                            <div>
                                <span class="block text-(--b-heading) mb-6">{{ $item['extra_text'] }}</span>
                                <ul>
                                    @foreach ($pb->lines($item['features']) as $line)
                                    <li class="flex mb-4 items-center">
                                        <span class="shrink-0">
                                            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="currentColor"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </span>
                                        <span class="text-(--b-heading) ml-3">{{ $line }}</span>
                                    </li>
                                    @endforeach
                                    </ul>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div class="w-full lg:w-1/3 px-4">
                        <div>
                            <div class="pb-card mb-10 p-8 bg-(--b-heading)/10 shadow-md">
                                <svg width="56" height="56" viewbox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 8C0 3.58172 3.58172 0 8 0H48C52.4183 0 56 3.58172 56 8V48C56 52.4183 52.4183 56 48 56H8C3.58172 56 0 52.4183 0 48V8Z" fill="white"></path>
                                    <path d="M23.3333 12.4445C22.7441 12.4445 22.2055 12.7774 21.942 13.3043L14.1642 28.8599C13.9231 29.3421 13.9489 29.9148 14.2323 30.3734C14.5158 30.832 15.0164 31.1111 15.5556 31.1111H21.341L18.7131 41.6227C18.5461 42.2907 18.8381 42.989 19.4309 43.3392C20.0237 43.6895 20.7762 43.6084 21.2807 43.1399L43.0585 22.9177C43.5272 22.4824 43.6817 21.8046 43.4479 21.2092C43.2141 20.6138 42.6397 20.2222 42 20.2222H35.4141L38.6672 14.8003C38.9555 14.3198 38.9631 13.7213 38.687 13.2336C38.4109 12.7459 37.8938 12.4445 37.3333 12.4445H23.3333Z" fill="currentColor"></path>
                                    <mask maskunits="userSpaceOnUse" x="14" y="12" width="30" height="32">
                                    <path d="M23.3333 12.4445C22.7441 12.4445 22.2055 12.7774 21.942 13.3043L14.1642 28.8599C13.9231 29.3421 13.9489 29.9148 14.2323 30.3734C14.5158 30.832 15.0164 31.1111 15.5556 31.1111H21.341L18.7131 41.6227C18.5461 42.2907 18.8381 42.989 19.4309 43.3392C20.0237 43.6895 20.7762 43.6084 21.2807 43.1399L43.0585 22.9177C43.5272 22.4824 43.6817 21.8046 43.4479 21.2092C43.2141 20.6138 42.6397 20.2222 42 20.2222H35.4141L38.6672 14.8003C38.9555 14.3198 38.9631 13.7213 38.687 13.2336C38.4109 12.7459 37.8938 12.4445 37.3333 12.4445H23.3333Z" fill="currentColor"></path>
                                    </mask>
                                    <g mask="url(#mask0_210_3400)">
                                    <rect x="9.33337" y="12.8334" width="36.1667" height="33.8333" fill="currentColor"></rect>
                                    </g>
                                </svg>
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <span class="block mt-8 mb-4">{{ $data['extra_text_4'] }}</span>
                                @endif
                                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                <span class="block mb-6">{{ $data['extra_text_5'] }}</span>
                                @endif
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <p class="mb-8">{{ $data['extra_text_6'] }}</p>
                                @endif
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group w-full"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                            <div>
                                @if ($elements['note'] && filled($data['note']))
                                <span class="block text-(--b-heading) mb-6">{{ $data['note'] }}</span>
                                @endif
                                @if ($elements['items'] && filled($data['items']))
                                <ul>
                                    @foreach ($data['items'] as $item)
                                    <li class="flex mb-4 items-center">
                                        <span class="shrink-0">
                                            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="currentColor"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </span>
                                        <span class="text-(--b-heading) ml-3">{{ $item['text'] }}</span>
                                    </li>
                                    @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
