<div class="from-(--b-accent) via-(--b-accent) to-(--b-accent) overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-center text-5xl font-bold mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading)/70 text-center mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="p-1 mb-20 rounded-full border border-(--b-background)/20 bg-(--b-heading)/5 flex items-center w-60 mx-auto gap-4">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'py-1 px-3 text-(--b-heading) text-sm font-medium'])
            @if ($elements['note'] && filled($data['note']))
            <span class="flex-1 py-1 px-3 flex items-center justify-center gap-2">{{ $data['note'] }}</span>
            @endif
        </div>
        <div class="max-w-5xl mx-auto">
            <div class="rounded-2xl border border-(--b-text)/30 bg-(--b-accent) p-10 mb-8">
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <p class="text-(--b-heading) text-center text-3xl font-semibold mb-2">{{ $item['text'] }}</p>
                @endforeach
                @endif
                <div class="w-full h-px bg-(--b-heading)/10 mb-6"></div>
                <div class="flex items-center justify-between flex-wrap gap-4 mb-6">
                    <div class="flex items-end justify-center gap-1 flex-wrap">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h2 class="text-(--b-heading) text-5xl font-semibold">{{ $data['extra_text'] }}</h2>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <span class="text-(--b-heading)/50 mb-1">{{ $data['extra_text_2'] }}</span>
                        @endif
                    </div>
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <span class="group relative inline-block mb-8 p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                        <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                            <p class="text-(--b-button-text)">{{ $data['extra_text_3'] }}</p>
                        </div>
                    </span>
                    @endif
                </div>
                <div class="w-full h-px bg-(--b-heading)/10 mb-10"></div>
                @if ($elements['items_2'] && filled($data['items_2']))
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['items_2'] as $item)
                    <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" opacity="0.5" viewbox="0 0 20 20" fill="none">
                                <path d="M13.3332 3.54163C13.3332 4.57496 12.4915 5.41663 11.4582 5.41663H8.5415C8.02484 5.41663 7.55817 5.20829 7.2165 4.86663C6.87484 4.52496 6.6665 4.05829 6.6665 3.54163C6.6665 2.50829 7.50817 1.66663 8.5415 1.66663H11.4582C11.9748 1.66663 12.4415 1.87496 12.7832 2.21663C13.1248 2.55829 13.3332 3.02496 13.3332 3.54163Z" fill="white"></path>
                                <path d="M15.6918 4.19164C15.5002 4.0333 15.2835 3.9083 15.0502 3.81664C14.8085 3.72497 14.5668 3.91664 14.5168 4.16664C14.2335 5.59164 12.9752 6.66664 11.4585 6.66664H8.54183C7.7085 6.66664 6.92516 6.34164 6.3335 5.74997C5.90016 5.31664 5.60016 4.76664 5.4835 4.17497C5.4335 3.92497 5.1835 3.72497 4.94183 3.82497C3.97516 4.21664 3.3335 5.09997 3.3335 6.87497V15C3.3335 17.5 4.82516 18.3333 6.66683 18.3333H13.3335C15.1752 18.3333 16.6668 17.5 16.6668 15V6.87497C16.6668 5.51664 16.2918 4.6833 15.6918 4.19164ZM6.66683 10.2083H10.0002C10.3418 10.2083 10.6252 10.4916 10.6252 10.8333C10.6252 11.175 10.3418 11.4583 10.0002 11.4583H6.66683C6.32516 11.4583 6.04183 11.175 6.04183 10.8333C6.04183 10.4916 6.32516 10.2083 6.66683 10.2083ZM13.3335 14.7916H6.66683C6.32516 14.7916 6.04183 14.5083 6.04183 14.1666C6.04183 13.825 6.32516 13.5416 6.66683 13.5416H13.3335C13.6752 13.5416 13.9585 13.825 13.9585 14.1666C13.9585 14.5083 13.6752 14.7916 13.3335 14.7916Z" fill="white"></path>
                            </svg>
                            <span class="text-(--b-heading)">{{ $item['text'] }}</span>
                        </div>
                    </div>
                    @endforeach
                    </div>
                @endif
            </div>
            <div class="rounded-2xl border border-(--b-text)/30 bg-(--b-accent) p-10">
                @if ($elements['items_3'] && filled($data['items_3']))
                @foreach ($data['items_3'] as $item)
                <p class="text-(--b-heading) text-center text-3xl font-semibold mb-2">{{ $item['text'] }}</p>
                @endforeach
                @endif
                <div class="w-full h-px bg-(--b-heading)/10 mb-6"></div>
                <div class="flex items-center justify-between flex-wrap gap-4 mb-6">
                    <div class="flex items-end justify-center gap-1 flex-wrap">
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <h2 class="text-(--b-heading) text-5xl font-semibold">{{ $data['extra_text_4'] }}</h2>
                        @endif
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <span class="text-(--b-heading)/50 mb-1">{{ $data['extra_text_5'] }}</span>
                        @endif
                    </div>
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <span class="group relative inline-block mb-8 p-0.5 font-semibold overflow-hidden rounded-full">
                        <div class="relative z-50 flex items-center py-2 px-4 bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                            <p class="text-(--b-accent)">{{ $data['extra_text_6'] }}</p>
                        </div>
                    </span>
                    @endif
                </div>
                <div class="relative h-3 mb-5">
                    <div class="flex h-full">
                        <div class="w-1/3 bg-(--b-accent) rounded-tl-3xl rounded-bl-3xl"></div>
                        <div class="w-2/3 bg-(--b-heading)/20 rounded-tr-3xl rounded-br-3xl"></div>
                    </div>
                    <div class="absolute left-1/3 top-1/2 transform -translate-y-1/2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" fill="currentColor" stroke="currentColor" stroke-width="4"></circle>
                            <circle cx="12" cy="12" r="4" fill="white"></circle>
                        </svg>
                    </div>
                </div>
                <div class="w-full h-px bg-(--b-heading)/10 mb-10"></div>
                @if ($elements['items_4'] && filled($data['items_4']))
                <div class="flex flex-wrap -m-4">
                    @foreach ($data['items_4'] as $item)
                    <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" opacity="0.5" viewbox="0 0 20 20" fill="none">
                                <path d="M13.3332 3.54163C13.3332 4.57496 12.4915 5.41663 11.4582 5.41663H8.5415C8.02484 5.41663 7.55817 5.20829 7.2165 4.86663C6.87484 4.52496 6.6665 4.05829 6.6665 3.54163C6.6665 2.50829 7.50817 1.66663 8.5415 1.66663H11.4582C11.9748 1.66663 12.4415 1.87496 12.7832 2.21663C13.1248 2.55829 13.3332 3.02496 13.3332 3.54163Z" fill="white"></path>
                                <path d="M15.6918 4.19164C15.5002 4.0333 15.2835 3.9083 15.0502 3.81664C14.8085 3.72497 14.5668 3.91664 14.5168 4.16664C14.2335 5.59164 12.9752 6.66664 11.4585 6.66664H8.54183C7.7085 6.66664 6.92516 6.34164 6.3335 5.74997C5.90016 5.31664 5.60016 4.76664 5.4835 4.17497C5.4335 3.92497 5.1835 3.72497 4.94183 3.82497C3.97516 4.21664 3.3335 5.09997 3.3335 6.87497V15C3.3335 17.5 4.82516 18.3333 6.66683 18.3333H13.3335C15.1752 18.3333 16.6668 17.5 16.6668 15V6.87497C16.6668 5.51664 16.2918 4.6833 15.6918 4.19164ZM6.66683 10.2083H10.0002C10.3418 10.2083 10.6252 10.4916 10.6252 10.8333C10.6252 11.175 10.3418 11.4583 10.0002 11.4583H6.66683C6.32516 11.4583 6.04183 11.175 6.04183 10.8333C6.04183 10.4916 6.32516 10.2083 6.66683 10.2083ZM13.3335 14.7916H6.66683C6.32516 14.7916 6.04183 14.5083 6.04183 14.1666C6.04183 13.825 6.32516 13.5416 6.66683 13.5416H13.3335C13.6752 13.5416 13.9585 13.825 13.9585 14.1666C13.9585 14.5083 13.6752 14.7916 13.3335 14.7916Z" fill="white"></path>
                            </svg>
                            <span class="text-(--b-heading)">{{ $item['text'] }}</span>
                        </div>
                    </div>
                    @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
