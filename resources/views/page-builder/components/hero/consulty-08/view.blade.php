<div class="px-8 md:px-20 bg-center bg-no-repeat bg-cover relative overflow-hidden overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="relative">
        <div class="relative max-w-xs sm:max-w-sm lg:max-w-lg xl:max-w-5xl">
            <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl sm:text-5xl lg:text-7xl xl:text-9xl font-medium">{{ $data['title'] }}</h1>
        </div>
        <div class="pl-16 sm:pl-32 lg:pl-56 mb-32">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h1 class="font-heading tracking-tight text-(--b-heading) text-4xl sm:text-5xl lg:text-7xl xl:text-9xl font-medium mb-6">{{ $data['subtitle'] }}</h1>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-heading) text-xl mb-8 max-w-xl">{{ $data['extra_text'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary border px-6 py-4 h-16 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66666H7.33333C4.38781 6.66666 2 9.05447 2 12V13.3333M14 6.66666L10 10.6667M14 6.66666L10 2.66666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        </div>
        <div class="flex justify-end">
            <span class="group inline-block">
                <div class="flex items-center flex-wrap gap-1">
                    @if ($elements['note'] && filled($data['note']))
                    <span class="text-(--b-heading) text-sm transition duration-200">{{ $data['note'] }}</span>
                    @endif
                    <div class="text-(--b-heading) transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.35147 8.75137C6.8201 8.28275 7.5799 8.28275 8.04853 8.75137L12 12.7028L15.9515 8.75137C16.4201 8.28275 17.1799 8.28275 17.6485 8.75137C18.1172 9.22 18.1172 9.9798 17.6485 10.4484L12.8485 15.2484C12.3799 15.7171 11.6201 15.7171 11.1515 15.2484L6.35147 10.4484C5.88284 9.9798 5.88284 9.22 6.35147 8.75137Z" fill="currentColor"></path>
                        </svg>
                    </div>
                </div>
            </span>
        </div>
    </div>
</div>
