<div class="relative overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4 relative">
            <div class="max-w-2xl mx-auto text-center mb-20">
                <h1 class="font-heading text-5xl sm:text-6xl tracking-xs text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-lg text-(--b-heading) opacity-80">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="flex flex-wrap -mx-4 mb-24">
                <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
                    <div class="relative pt-14 pb-8 px-8 bg-(--b-heading) rounded-2xl overflow-hidden text-(--b-background)">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <span class="block text-2xl font-medium mb-6">{{ $data['extra_text'] }}</span>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <div class="flex items-center mb-6">{{ $data['extra_text_2'] }}</div>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <p class="text-lg mb-8">{{ $data['extra_text_3'] }}</p>
                        @endif
                        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary inline-flex w-full group py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                    </div>
                </div>
                <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
                    <div class="relative pt-14 pb-8 px-8 bg-(--b-accent) rounded-2xl overflow-hidden">
                        @if ($elements['note'] && filled($data['note']))
                        <div class="absolute top-0 left-0 w-full py-0.5 flex items-center justify-center bg-(--b-heading) text-(--b-background)">
                            <span class="text-xs leading-7">{{ $data['note'] }}</span>
                        </div>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <span class="block text-2xl font-medium mb-6">{{ $data['extra_text_4'] }}</span>
                        @endif
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <div class="flex items-center mb-6">{{ $data['extra_text_5'] }}</div>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="text-lg mb-8">{{ $data['extra_text_6'] }}</p>
                        @endif
                        @if ($elements['secondary_button'])
                        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary inline-flex w-full group py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                        @endif
                    </div>
                </div>
                <div class="w-full lg:w-1/3 px-4">
                    <div class="relative pt-14 pb-8 px-8 bg-(--b-heading) rounded-2xl overflow-hidden text-(--b-background)">
                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                        <span class="block text-2xl font-medium mb-6">{{ $data['extra_text_7'] }}</span>
                        @endif
                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                        <span class="block text-6xl mb-6">{{ $data['extra_text_8'] }}</span>
                        @endif
                        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                        <p class="text-lg mb-8">{{ $data['extra_text_9'] }}</p>
                        @endif
                        @if ($elements['link'])
                        <x-pb::button :pb="$pb" :button="$data['link']" class="pb-btn-secondary inline-flex w-full group py-4 px-6 items-center justify-center text-lg font-medium border"><x-slot:after><span class="transform group-hover:translate-x-1 transition-transform duration-200"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="pb-4 overflow-x-scroll">
                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                <h4 class="font-heading text-3xl font-medium text-center text-(--b-heading) mb-8">{{ $data['extra_text_10'] }}</h4>
                @endif
                <table class="min-w-max">
                    <thead>
                      <tr>
                        <th class="w-72 pr-4"></th>
                        @foreach ($data['plans'] as $item)
                        <th class="w-72 px-4">
                            <div class="py-4 px-2 bg-(--b-heading)/25 shadow-md rounded-2xl">
                                <span class="block font-medium text-(--b-background)/50">{{ $item['name'] }}</span>
                                <div class="flex items-center justify-center">{{ $item['price'] }}</div>
                            </div>
                        </th>
                        @endforeach
                        <th class="w-72 pl-4">
                            <div class="py-4 px-2 bg-(--b-heading)/25 shadow-md rounded-2xl">
                                @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                                <span class="block font-medium text-(--b-background)/50">{{ $data['extra_text_11'] }}</span>
                                @endif
                                @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                                <span class="font-medium text-(--b-background)/50">{{ $data['extra_text_12'] }}</span>
                                @endif
                            </div>
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      @if ($elements['items'] && filled($data['items']))
                      @foreach ($data['items'] as $item)
                      <tr>
                        <td>
                            <div class="py-8">
                                <span class="text-xl font-medium text-(--b-heading)">{{ $item['text'] }}</span>
                            </div>
                        </td>
                      </tr>
                      @endforeach
                      @endif
                      @if ($elements['items_2'] && filled($data['items_2']))
                      @foreach ($data['items_2'] as $item)
                      <tr>
                        @foreach ($pb->lines($item['features']) as $line)
                        <td class="border-b border-(--b-text)/25">
                            <div class="py-8">
                                <span class="text-sm text-(--b-heading)">{{ $line }}</span>
                            </div>
                        </td>
                        @endforeach
                        </tr>
                      @endforeach
                      @endif
                      @if ($elements['items_3'] && filled($data['items_3']))
                      @foreach ($data['items_3'] as $item)
                      <tr>
                        <td class="border-b border-(--b-text)/25">
                            <div class="py-8">
                                <span class="text-sm text-(--b-heading)">{{ $item['text'] }}</span>
                            </div>
                        </td>
                        <td class="border-b border-(--b-text)/25">
                            <div class="py-8 text-center">
                                <span class="inline-block">
                                    <svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.666504" width="20" height="20" rx="10" fill="currentColor"></rect>
                                        <path d="M15.4667 6.40002L8.8667 13L5.8667 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                        </td>
                        <td class="border-b border-(--b-text)/25">
                            <div class="py-8 text-center">
                                <span class="inline-block">
                                    <svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.666504" width="20" height="20" rx="10" fill="currentColor"></rect>
                                        <path d="M15.4667 6.40002L8.8667 13L5.8667 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                        </td>
                        <td class="border-b border-(--b-text)/25">
                            <div class="py-8 text-center">
                                <span class="inline-block">
                                    <svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.666504" width="20" height="20" rx="10" fill="currentColor"></rect>
                                        <path d="M15.4667 6.40002L8.8667 13L5.8667 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </div>
                        </td>
                      </tr>
                      @endforeach
                      @endif
                      </tbody>
                  </table>
            </div>
        </div>
    </div>
