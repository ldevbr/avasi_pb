<div class="px-4 md:px-20 bg-center bg-no-repeat bg-cover relative overflow-x-clip">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <h1 class="font-heading tracking-tight text-(--b-heading) text-center text-5xl md:text-7xl font-medium max-w-lg md:max-w-5xl mx-auto mb-6 relative">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-heading)/80 tracking-tight mb-10 text-center text-xl max-w-xl mx-auto relative">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center gap-4 mb-32 relative">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn h-16 px-6 py-4 inline-flex items-center justify-center gap-2 tracking-tight"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66667H7.33333C4.38781 6.66667 2 9.05449 2 12V13.3333M14 6.66667L10 10.6667M14 6.66667L10 2.66667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary border px-6 py-4 h-16 inline-flex items-center justify-center font-bold tracking-tight'])
        @endif
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap relative">
        @foreach ($data['items'] as $item)
        <div class="w-full lg:w-1/3">
            <span class="inline-block w-full py-3 border-b-2 border-(--b-text)/20">
                <p class="text-(--b-heading) font-semibold">{{ $item['text'] }}</p>
            </span>
        </div>
        @endforeach
        </div>
    @endif
</div>
