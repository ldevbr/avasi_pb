<div class="relative overflow-hidden overflow-x-clip">
    <div class="relative z-50">
        <div class="container mx-auto px-4">
            <h1 class="font-heading tracking-tight text-center text-(--b-heading) text-4xl md:text-6xl font-medium mb-6 max-w-xl md:max-w-5xl mx-auto">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="tracking-tight text-center text-(--b-text) text-lg mb-10">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex justify-center">
                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary h-16 border px-6 py-4 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66663H7.33333C4.38781 6.66663 2 9.05444 2 12V13.3333M14 6.66663L10 10.6666M14 6.66663L10 2.66663" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
        </div>
    </div>
</div>
