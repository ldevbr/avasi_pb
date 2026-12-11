<div class="relative overflow-x-clip">
  <div class="md:absolute md:top-0 md:right-0 w-full md:w-1/2 lg:w-2/5 h-64 md:h-full flex items-end bg-cover bg-no-repeat">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="flex w-full items-center justify-center pb-20 relative">
      <div class="inline-flex mr-10 items-center">
      </div>
      <div class="inline-flex items-center">
      </div>
    </div>
  </div>
  <div class="container mx-auto px-4">
    <div class="w-full md:w-1/2 lg:w-1/2 py-20 md:py-32">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <div class="overflow-hidden">
        <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            <div class="shrink-0 w-full p-3 snap-start">
                <h2 class="mt-6 mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mb-10 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="shrink-0 w-full p-3 snap-start">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h2 class="mt-6 mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text'] }}</h2>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="mb-10 text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                @endif
            </div>
            <div class="shrink-0 w-full p-3 snap-start">
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h2 class="mt-6 mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_3'] }}</h2>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <p class="mb-10 text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
                @endif
            </div>
            <div class="shrink-0 w-full p-3 snap-start">
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <h2 class="mt-6 mb-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_5'] }}</h2>
                @endif
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <p class="mb-10 text-lg text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                @endif
            </div>
        </div>
      </div>
      <div class="-mb-4">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex mb-4 mr-4 items-center py-4 px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
        @if ($elements['secondary_button'])
        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex mb-4 items-center text-(--b-heading) hover:underline"><x-slot:after><svg class="text-(--b-accent)" width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        @endif
      </div>
    </div>
  </div>
</div>
