<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <p class="tracking-tight text-(--b-text) font-medium text-center mb-4">{{ $data['badge'] }}</p>
        @endif
        <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-center mb-16 text-(--b-heading)">{{ $data['title'] }}</h1>
        <div class="flex flex-wrap -m-4 mb-16">
            @foreach ($data['plans'] as $item)
            <div class="w-full lg:w-1/3 p-4">
                <div class="border border-(--b-text)/20 rounded-2xl h-full">
                    <div class="p-10 bg-(--b-accent)/10 rounded-tl-2xl rounded-tr-2xl">
                        <p class="text-2xl tracking-tight font-semibold mb-1">{{ $item['name'] }}</p>
                        <p class="text-(--b-text) tracking-tight">{{ $item['text'] }}</p>
                    </div>
                    <div class="p-10">
                        <ul class="flex flex-col gap-4 mb-10">
                            @foreach ($pb->lines($item['features']) as $line)
                            <li class="flex gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 21.6C17.3019 21.6 21.6 17.302 21.6 12C21.6 6.69809 17.3019 2.40002 12 2.40002C6.69806 2.40002 2.39999 6.69809 2.39999 12C2.39999 17.302 6.69806 21.6 12 21.6ZM16.4485 10.4486C16.9172 9.97992 16.9172 9.22013 16.4485 8.7515C15.9799 8.28287 15.2201 8.28287 14.7515 8.7515L10.8 12.703L9.24852 11.1515C8.77989 10.6829 8.02009 10.6829 7.55147 11.1515C7.08284 11.6201 7.08284 12.3799 7.55147 12.8486L9.95147 15.2486C10.4201 15.7172 11.1799 15.7172 11.6485 15.2486L16.4485 10.4486Z" fill="currentColor"></path>
                                </svg>
                                <span class="tracking-tight font-medium">{{ $line }}</span>
                            </li>
                            @endforeach
                            </ul>
                        <h2 class="tracking-tight mb-8 text-(--b-heading)">{{ $item['price'] }}</h2>
                        <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary h-16 w-full border px-5 py-4 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewbox="0 0 17 16" fill="none"><path d="M14.5 6.66666H7.83333C4.88781 6.66666 2.5 9.05447 2.5 12V13.3333M14.5 6.66666L10.5 10.6667M14.5 6.66666L10.5 2.66666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="flex items-center justify-center flex-wrap gap-16">
            @foreach ($data['items'] as $item)
            <div class="flex items-center gap-2 flex-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewbox="0 0 25 24" fill="none">
                    <path d="M12.5 15V17M6.5 21H18.5C19.6046 21 20.5 20.1046 20.5 19V13C20.5 11.8954 19.6046 11 18.5 11H6.5C5.39543 11 4.5 11.8954 4.5 13V19C4.5 20.1046 5.39543 21 6.5 21ZM16.5 11V7C16.5 4.79086 14.7091 3 12.5 3C10.2909 3 8.5 4.79086 8.5 7V11H16.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
                <span class="tracking-tight">{{ $item['text'] }}</span>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
