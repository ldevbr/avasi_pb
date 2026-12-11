<div class="relative overflow-hidden overflow-x-clip">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-(--b-heading) text-center text-4xl md:text-5xl max-w-md md:max-w-xl mx-auto font-bold mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading) text-center mb-10">{{ $data['subtitle'] }}</p>
        @endif
        <div class="text-center">
            <span class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full">
                <div class="relative z-50 flex items-center py-3 px-5 bg-(--b-heading) group-hover:bg-(--b-heading) group-focus:bg-(--b-heading) rounded-full transition duration-200 text-(--b-background)">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="mr-2 text-(--b-accent) group-hover:text-(--b-accent) group-focus:text-(--b-accent)">{{ $data['extra_text'] }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
                        <path d="M5.49984 10H15.9165M15.9165 10L10.9165 5M15.9165 10L10.9165 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </span>
        </div>
    </div>
</div>
