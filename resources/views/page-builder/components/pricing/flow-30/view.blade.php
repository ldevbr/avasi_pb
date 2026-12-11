<div class="relative overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4 relative">
            <div class="max-w-2xl mb-20">
                <h1 class="font-heading text-5xl sm:text-6xl tracking-xs mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="flex md:flex-row flex-col mb-12 items-start md:items-center">
                <div>
                    <div class="flex justify-center items-center">
                        <div class="relative flex h-5 px-0.5 items-center justify-between transition duration-200 ease-linear rounded-full bg-(--b-surface) shadow-sm">
                            <span class="inline-block w-4 h-4 bg-(--b-background) rounded-full"></span>
                            <span class="inline-block w-4 h-4 rounded-full"></span>
                        </div>
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <span class="ml-4 font-medium">{{ $data['extra_text'] }}</span>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <span class="hidden ml-4 font-medium">{{ $data['extra_text_2'] }}</span>
                        @endif
                    </div>
                </div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="inline-block mt-5 md:mt-0 md:ml-6 px-2 text-sm leading-6 text-(--b-accent) font-medium bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_3'] }}</span>
                @endif
            </div>
            <div>
                @foreach ($data['plans'] as $item)
                <div class="relative mb-8 p-8 bg-(--b-background) shadow-md rounded-2xl overflow-hidden">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                <span class="block text-2xl font-medium mb-6">{{ $item['name'] }}</span>
                                <div class="flex items-center mb-6">
                                    <span class="text-6xl">{{ $item['price'] }}</span>
                                    <span class="hidden text-6xl">{{ $item['text'] }}</span>
                                    <span class="ml-4 text-xl font-medium text-(--b-text)">{{ $item['period'] }}</span>
                                    <span class="hidden ml-4 text-xl font-medium text-(--b-text)">{{ $item['extra_text'] }}</span>
                                </div>
                                <p class="text-lg mb-8">{{ $item['extra_text_2'] }}</p>
                                <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary inline-flex group py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                        </div>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <div>
                                <span class="block text-xl font-medium mb-6">{{ $item['extra_text_3'] }}</span>
                                <ul>
                                    @foreach ($pb->lines($item['features']) as $line)
                                    <li class="flex mb-4 items-center">
                                        <span class="shrink-0">
                                            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="currentColor"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </span>
                                        <span class="ml-3">{{ $line }}</span>
                                    </li>
                                    @endforeach
                                    </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="relative p-8 bg-(--b-accent) shadow-md rounded-2xl overflow-hidden">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <span class="block text-2xl font-medium text-(--b-button-text) mb-6">{{ $data['extra_text_4'] }}</span>
                                @endif
                                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                <span class="block text-6xl text-(--b-button-text) mb-6">{{ $data['extra_text_5'] }}</span>
                                @endif
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <p class="text-lg text-(--b-button-text) opacity-80 mb-8">{{ $data['extra_text_6'] }}</p>
                                @endif
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex group py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <div>
                                @if ($elements['note'] && filled($data['note']))
                                <span class="block text-xl font-medium text-(--b-button-text) mb-6">{{ $data['note'] }}</span>
                                @endif
                                @if ($elements['items'] && filled($data['items']))
                                <ul>
                                    @foreach ($data['items'] as $item)
                                    <li class="flex mb-4 items-center">
                                        <span class="shrink-0">
                                            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="currentColor"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </span>
                                        <span class="ml-3 text-(--b-button-text)">{{ $item['text'] }}</span>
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
