<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="max-w-xl mx-auto lg:max-w-none">
                <div class="max-w-2xl mb-14 md:mb-20">
                    <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="flex md:flex-row flex-col mb-12 items-start md:items-center justify-end">
                    <div>
                        <div class="flex justify-center items-center">
                            <div class="relative flex h-5 px-0.5 items-center justify-between transition duration-200 ease-linear rounded-full bg-(--b-surface) shadow-sm">
                                <span class="inline-block w-4 h-4 bg-(--b-background) rounded-full"></span>
                                <span class="inline-block w-4 h-4 rounded-full"></span>
                            </div>
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <span class="ml-4">{{ $data['extra_text'] }}</span>
                            @endif
                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                            <span class="ml-4">{{ $data['extra_text_2'] }}</span>
                            @endif
                        </div>
                    </div>
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <span class="text-sm inline-block mt-5 md:mt-0 md:ml-6 px-2 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_3'] }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap -mx-4 mb-20">
                    <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="pb-card relative xl:h-87 p-8 mb-10 bg-(--b-background) shadow-md overflow-hidden">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-6">
                                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                    <span class="block mb-6">{{ $data['extra_text_4'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                    <div class="flex items-center">{{ $data['extra_text_5'] }}</div>
                                    @endif
                                </div>
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <p class="mb-8">{{ $data['extra_text_6'] }}</p>
                                @endif
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group w-full"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                        </div>
                        <div>
                            <div>
                                @if ($elements['note'] && filled($data['note']))
                                <span class="block mb-6">{{ $data['note'] }}</span>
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
                                        <span class="ml-3">{{ $item['text'] }}</span>
                                    </li>
                                    @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 px-4">
                        <div class="pb-card relative xl:h-87 p-8 mb-10 bg-(--b-accent) shadow-md overflow-hidden">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-8">
                                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                    <span class="block mb-6 text-(--b-button-text)">{{ $data['extra_text_7'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                                    <span class="block mb-6 text-(--b-button-text)">{{ $data['extra_text_8'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                                    <p class="text-(--b-button-text) opacity-80">{{ $data['extra_text_9'] }}</p>
                                    @endif
                                </div>
                                @if ($elements['secondary_button'])
                                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn group mt-auto w-full"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div>
                                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                                <span class="block mb-6">{{ $data['extra_text_10'] }}</span>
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
                                        <span class="ml-3">{{ $item['text'] }}</span>
                                    </li>
                                    @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pb-card sm:flex py-10 px-5 sm:px-10 bg-(--b-accent)">
                    <div class="mb-4 sm:mb-0 sm:mr-6">
                        <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="white"></path>
                            <path d="M13.6761 15.5618C11.7952 17.8602 10.6667 20.7983 10.6667 24C10.6667 27.2017 11.7952 30.1399 13.6761 32.4384L18.9201 27.1944C18.3372 26.2694 18 25.1741 18 24C18 22.826 18.3372 21.7307 18.9201 20.8058L13.6761 15.5618Z" fill="currentColor"></path>
                            <path d="M15.5617 13.6761L20.8057 18.9201C21.7306 18.3372 22.8259 18 24 18C25.1741 18 26.2694 18.3372 27.1944 18.9201L32.4384 13.6761C30.1399 11.7952 27.2017 10.6667 24 10.6667C20.7983 10.6667 17.8602 11.7952 15.5617 13.6761Z" fill="currentColor"></path>
                            <path d="M34.324 15.5618L29.08 20.8058C29.6628 21.7307 30 22.826 30 24C30 25.1741 29.6628 26.2694 29.0799 27.1944L34.3239 32.4384C36.2049 30.1399 37.3334 27.2017 37.3334 24C37.3334 20.7984 36.2049 17.8603 34.324 15.5618Z" fill="currentColor"></path>
                            <path d="M32.4383 34.324L27.1943 29.08C26.2693 29.6628 25.1741 30 24 30C22.826 30 21.7307 29.6628 20.8058 29.08L15.5618 34.324C17.8603 36.2049 20.7984 37.3334 24 37.3334C27.2017 37.3334 30.1398 36.2049 32.4383 34.324Z" fill="currentColor"></path>
                        </svg>
                    </div>
                    <div>
                        @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                        <h5 class="mb-4 text-(--b-heading)">{{ $data['extra_text_11'] }}</h5>
                        @endif
                        <p>
                            @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                            <span>{{ $data['extra_text_12'] }}</span>
                            @endif
                            @if ($elements['link'])
                            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block text-(--b-button-text)'])
                            @endif
                            @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
                            <span>{{ $data['extra_text_13'] }}</span>
                            @endif
                            @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
                            <span class="text-(--b-button-text)">{{ $data['extra_text_14'] }}</span>
                            @endif
                            @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
                            <span>{{ $data['extra_text_15'] }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
