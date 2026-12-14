<div class="relative overflow-hidden overflow-x-clip">
        <div class="pb-container relative">
            <div class="max-w-2xl mb-20">
                <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="flex md:flex-row flex-col mb-12 items-start md:items-center">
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
            <div>
                @foreach ($data['plans'] as $item)
                <div class="pb-card relative mb-8 p-8 bg-(--b-heading) shadow-md overflow-hidden text-(--b-background)">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                <span class="pb-heading block mb-6 text-(--b-background)">{{ $item['name'] }}</span>
                                <div class="pb-price flex items-center mb-6 text-(--b-background)">{{ $item['price'] }}</div>
                                <p class="mb-8">{{ $item['text'] }}</p>
                                <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary group text-(--b-background)"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                        </div>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <div>
                                <span class="block mb-6">{{ $item['extra_text'] }}</span>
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
                <div class="pb-card relative p-8 bg-(--b-heading)/10 shadow-md overflow-hidden">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                <span class="block mb-6">{{ $data['extra_text_4'] }}</span>
                                @endif
                                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                <span class="block mb-6">{{ $data['extra_text_5'] }}</span>
                                @endif
                                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                <p class="opacity-80 mb-8">{{ $data['extra_text_6'] }}</p>
                                @endif
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                            </div>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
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
                                                <path d="M14.8 6.3999L8.19995 12.9999L5.19995 9.9999" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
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
            </div>
        </div>
    </div>
