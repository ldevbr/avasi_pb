<div class="relative overflow-hidden overflow-x-clip">
    <div class="relative z-50">
        <div class="pb-container">
            <h1 class="pb-title pb-container text-center text-(--b-heading) mb-6 max-w-xl">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-center text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex justify-center">
                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66663H7.33333C4.38781 6.66663 2 9.05444 2 12V13.3333M14 6.66663L10 10.6666M14 6.66663L10 2.66663" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
        </div>
    </div>
</div>
