<div class="p-5 overflow-x-clip">
    <div class="rounded-2xl px-4 md:px-14 bg-center bg-no-repeat bg-cover relative">
        @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
        <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
        @endif
        <div class="relative">
            <h1 class="font-heading tracking-tight text-5xl md:text-7xl text-(--b-heading) font-medium max-w-xs md:max-w-xl mb-6">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="tracking-tight text-(--b-heading) text-lg mb-8 max-w-md">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary border px-6 py-4 h-16 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66666H7.33333C4.38781 6.66666 2 9.05447 2 12V13.3333M14 6.66666L10 10.6667M14 6.66666L10 2.66666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
    </div>
</div>
