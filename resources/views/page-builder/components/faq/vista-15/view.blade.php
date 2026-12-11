<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-5xl text-center font-bold mb-6">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap justify-center gap-3 mb-16">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-heading)">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center gap-2 text-(--b-accent) hover:text-(--b-accent) transition duration-200"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        <div class="max-w-5xl mx-auto">
            <span class="w-full py-6 border-t border-b border-(--b-text)/10">
                <div class="flex items-center justify-between gap-4">
                    @if ($elements['note'] && filled($data['note']))
                    <p class="text-(--b-heading) text-lg font-semibold text-left">{{ $data['note'] }}</p>
                    @endif
                    <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 p-2 w-10 h-10 flex items-center justify-center">
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <div class="overflow-hidden max-h-0 duration-500">
                    <p class="text-(--b-heading) text-lg text-left mt-5">{{ $data['extra_text'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full py-6 border-b border-(--b-text)/10">
                <div class="flex items-center justify-between gap-4">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="text-(--b-heading) text-lg font-semibold text-left">{{ $data['extra_text_2'] }}</p>
                    @endif
                    <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 p-2 w-10 h-10 flex items-center justify-center">
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <div class="overflow-hidden max-h-0 duration-500">
                    <p class="text-(--b-heading) text-lg text-left mt-5">{{ $data['extra_text_3'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full py-6 border-b border-(--b-text)/10">
                <div class="flex items-center justify-between gap-4">
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <p class="text-(--b-heading) text-lg font-semibold text-left">{{ $data['extra_text_4'] }}</p>
                    @endif
                    <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 p-2 w-10 h-10 flex items-center justify-center">
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <div class="overflow-hidden max-h-0 duration-500">
                    <p class="text-(--b-heading) text-lg text-left mt-5">{{ $data['extra_text_5'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full py-6 border-b border-(--b-text)/10">
                <div class="flex items-center justify-between gap-4">
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="text-(--b-heading) text-lg font-semibold text-left">{{ $data['extra_text_6'] }}</p>
                    @endif
                    <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 p-2 w-10 h-10 flex items-center justify-center">
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <div class="overflow-hidden max-h-0 duration-500">
                    <p class="text-(--b-heading) text-lg text-left mt-5">{{ $data['extra_text_7'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full py-6 border-b border-(--b-text)/10">
                <div class="flex items-center justify-between gap-4">
                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                    <p class="text-(--b-heading) text-lg font-semibold text-left">{{ $data['extra_text_8'] }}</p>
                    @endif
                    <div class="rounded-full bg-(--b-accent) border border-(--b-text)/10 p-2 w-10 h-10 flex items-center justify-center">
                        <span class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <div class="overflow-hidden max-h-0 duration-500">
                    <p class="text-(--b-heading) text-lg text-left mt-5">{{ $data['extra_text_9'] }}</p>
                </div>
                @endif
            </span>
        </div>
    </div>
</div>
