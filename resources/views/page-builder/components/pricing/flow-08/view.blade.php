<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto lg:max-w-none">
                <div class="max-w-2xl mb-14 md:mb-20">
                    <h1 class="font-heading text-5xl sm:text-6xl text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-lg text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="flex md:flex-row flex-col mb-12 items-start md:items-center justify-end">
                    <div>
                        <div class="flex justify-center items-center">
                            <div class="relative flex h-5 px-0.5 items-center justify-between transition duration-200 ease-linear rounded-full bg-(--b-heading) shadow-sm text-(--b-background)">
                                <span class="inline-block w-4 h-4 bg-(--b-heading) rounded-full text-(--b-background)"></span>
                                <span class="inline-block w-4 h-4 rounded-full"></span>
                            </div>
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <span class="ml-4 font-medium text-(--b-heading)">{{ $data['extra_text'] }}</span>
                            @endif
                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                            <span class="hidden ml-4 font-medium text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
                            @endif
                        </div>
                    </div>
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <span class="inline-block mt-5 md:mt-0 md:ml-6 px-2 text-sm leading-6 text-(--b-accent) font-medium bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_3'] }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap -mx-4 mb-20">
                    <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="relative xl:h-87 p-8 mb-10 bg-(--b-heading) rounded-2xl shadow-md overflow-hidden text-(--b-background)">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-6">
                                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                    <span class="block mb-6 text-2xl font-medium">{{ $data['extra_text_4'] }}</span>
                                    @endif
                                    <div class="flex items-center">
                                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                        <span class="text-6xl">{{ $data['extra_text_5'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                        <span class="hidden text-6xl">{{ $data['extra_text_6'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                        <span class="ml-4 text-xl font-medium text-(--b-background)">{{ $data['extra_text_7'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                                        <span class="hidden ml-4 text-xl font-medium text-(--b-background)">{{ $data['extra_text_8'] }}</span>
                                        @endif
                                    </div>
                                </div>
                                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                                <p class="text-lg mb-8">{{ $data['extra_text_9'] }}</p>
                                @endif
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex group w-full py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                        </div>
                        <div>
                            <div>
                                @if ($elements['note'] && filled($data['note']))
                                <span class="block text-xl font-medium text-(--b-heading) mb-6">{{ $data['note'] }}</span>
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
                    <div class="w-full lg:w-1/2 px-4">
                        <div class="relative xl:h-87 p-8 mb-10 bg-(--b-accent) rounded-2xl shadow-md overflow-hidden">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-8">
                                    @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                                    <span class="block mb-6 text-2xl font-medium">{{ $data['extra_text_10'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                                    <span class="block mb-6 text-6xl">{{ $data['extra_text_11'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                                    <p class="text-lg">{{ $data['extra_text_12'] }}</p>
                                    @endif
                                </div>
                                @if ($elements['secondary_button'])
                                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex group mt-auto w-full py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div>
                                @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
                                <span class="block text-xl font-medium text-(--b-heading) mb-6">{{ $data['extra_text_13'] }}</span>
                                @endif
                                @if ($elements['items_2'] && filled($data['items_2']))
                                <ul>
                                    @foreach ($data['items_2'] as $item)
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
                <div class="sm:flex py-10 px-5 sm:px-10 bg-(--b-accent)/10 rounded-2xl">
                    <div class="mb-4 sm:mb-0 sm:mr-6">
                        <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="currentColor"></path>
                            <path d="M13.676 15.5617C11.7951 17.8602 10.6666 20.7983 10.6666 24C10.6666 27.2017 11.7951 30.1398 13.6761 32.4383L18.9201 27.1943C18.3372 26.2694 18 25.174 18 24C18 22.8259 18.3372 21.7306 18.92 20.8057L13.676 15.5617Z" fill="currentColor"></path>
                            <path d="M15.5616 13.6761L20.8056 18.9201C21.7306 18.3372 22.8259 18 24 18C25.174 18 26.2694 18.3372 27.1943 18.9201L32.4383 13.6761C30.1398 11.7951 27.2017 10.6666 24 10.6666C20.7982 10.6666 17.8601 11.7951 15.5616 13.6761Z" fill="currentColor"></path>
                            <path d="M34.3239 15.5617L29.0799 20.8057C29.6628 21.7307 30 22.8259 30 24C30 25.174 29.6627 26.2693 29.0799 27.1943L34.3238 32.4383C36.2048 30.1398 37.3333 27.2017 37.3333 24C37.3333 20.7983 36.2048 17.8602 34.3239 15.5617Z" fill="currentColor"></path>
                            <path d="M32.4382 34.3239L27.1942 29.0799C26.2693 29.6628 25.174 30 24 30C22.8259 30 21.7307 29.6628 20.8057 29.0799L15.5617 34.3239C17.8602 36.2048 20.7983 37.3333 24 37.3333C27.2016 37.3333 30.1397 36.2048 32.4382 34.3239Z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <div>
                        @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
                        <h5 class="text-xl font-medium mb-4 text-(--b-heading)">{{ $data['extra_text_14'] }}</h5>
                        @endif
                        <p class="text-(--b-text)">
                            @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
                            <span>{{ $data['extra_text_15'] }}</span>
                            @endif
                            @if ($elements['link'])
                            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-(--b-background) font-medium underline'])
                            @endif
                            @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
                            <span>{{ $data['extra_text_16'] }}</span>
                            @endif
                            @if ($elements['extra_text_17'] && filled($data['extra_text_17']))
                            <span class="text-(--b-background) font-medium">{{ $data['extra_text_17'] }}</span>
                            @endif
                            @if ($elements['extra_text_18'] && filled($data['extra_text_18']))
                            <span>{{ $data['extra_text_18'] }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
