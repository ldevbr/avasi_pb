<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto lg:max-w-none">
                <div class="flex flex-wrap items-center -mx-4 mb-20">
                    <div class="w-full lg:w-3/5 px-4 mb-10 lg:mb-0">
                        <h1 class="font-heading text-5xl sm:text-6xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="w-full lg:w-2/5 lg:text-right px-4">
                        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex items-center p-6 text-lg font-medium shadow-md"><x-slot:before><svg width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 8C0 3.58172 3.58172 0 8 0H32C36.4183 0 40 3.58172 40 8V32C40 36.4183 36.4183 40 32 40H8C3.58172 40 0 36.4183 0 32V8Z" fill="currentColor"></path><path d="M11.3966 12.9681C9.82919 14.8835 8.88879 17.332 8.88879 20C8.88879 22.6681 9.82922 25.1166 11.3967 27.032L15.7667 22.662C15.2809 21.8912 14.9999 20.9784 14.9999 20C14.9999 19.0217 15.2809 18.1089 15.7666 17.3381L11.3966 12.9681Z" fill="currentColor"></path><path d="M12.9679 11.3968L17.3379 15.7668C18.1087 15.281 19.0215 15 19.9999 15C20.9783 15 21.8911 15.2811 22.6619 15.7668L27.0319 11.3968C25.1165 9.82934 22.668 8.88892 19.9999 8.88892C17.3318 8.88892 14.8834 9.82933 12.9679 11.3968Z" fill="currentColor"></path><path d="M28.6032 12.9682L24.2332 17.3382C24.7189 18.1089 24.9999 19.0217 24.9999 20C24.9999 20.9784 24.7189 21.8912 24.2332 22.662L28.6031 27.032C30.1706 25.1166 31.111 22.6681 31.111 20C31.111 17.332 30.1706 14.8836 28.6032 12.9682Z" fill="currentColor"></path><path d="M27.0318 28.6033L22.6618 24.2333C21.891 24.719 20.9783 25 19.9999 25C19.0216 25 18.1088 24.719 17.338 24.2333L12.968 28.6033C14.8834 30.1707 17.3319 31.1111 19.9999 31.1111C22.668 31.1111 25.1164 30.1707 27.0318 28.6033Z" fill="currentColor"></path></svg></x-slot:before><x-slot:after><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.69995 12H18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 5.69995L18.3 12L12 18.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                    </div>
                </div>
                <div class="flex flex-wrap -mx-4">
                    <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="p-8 bg-(--b-background) rounded-2xl shadow-md">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-6">
                                    @if ($elements['note'] && filled($data['note']))
                                    <span class="block mb-6 text-2xl font-medium">{{ $data['note'] }}</span>
                                    @endif
                                    @if ($elements['extra_text'] && filled($data['extra_text']))
                                    <div class="flex items-center">{{ $data['extra_text'] }}</div>
                                    @endif
                                </div>
                                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                <p class="text-lg mb-8">{{ $data['extra_text_2'] }}</p>
                                @endif
                                @if ($elements['secondary_button'])
                                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary inline-flex group mb-8 w-full py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                                @endif
                                <div>
                                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                    <span class="block text-xl font-medium mb-6">{{ $data['extra_text_3'] }}</span>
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
                    </div>
                    <div class="w-full lg:w-1/2 px-4">
                        <div class="relative h-full p-8 rounded-2xl bg-(--b-accent) shadow-md overflow-hidden">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-8">
                                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                    <span class="block mb-6 text-2xl font-medium text-(--b-button-text)">{{ $data['extra_text_4'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                    <span class="block mb-6 text-6xl text-(--b-button-text)">{{ $data['extra_text_5'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                    <p class="text-lg text-(--b-button-text) opacity-80">{{ $data['extra_text_6'] }}</p>
                                    @endif
                                </div>
                                @if ($elements['link'])
                                <x-pb::button :pb="$pb" :button="$data['link']" class="pb-btn inline-flex group mt-auto mb-8 w-full py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                                @endif
                                <div>
                                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                    <span class="block text-xl font-medium text-(--b-button-text) mb-6">{{ $data['extra_text_7'] }}</span>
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
                                            <span class="text-(--b-button-text) ml-3">{{ $item['text'] }}</span>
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
    </div>
