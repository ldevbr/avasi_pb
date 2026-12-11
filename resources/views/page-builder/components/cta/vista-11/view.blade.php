<div class="from-(--b-background) via-(--b-accent) to-(--b-accent) relative overflow-hidden overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-center text-4xl md:text-5xl font-bold mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading) text-center text-lg mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="text-center">
            <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full hover:shadow-none focus:shadow-none">
                <div class="relative z-50 flex items-center py-3 px-5 bg-(--b-accent) group-hover:bg-(--b-accent) group-focus:bg-(--b-accent) rounded-full transition duration-200">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="mr-3 text-(--b-button-text)">{{ $data['extra_text'] }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                        <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </span>
        </div>
    </div>
</div>
