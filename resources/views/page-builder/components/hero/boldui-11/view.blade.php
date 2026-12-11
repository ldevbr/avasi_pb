<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 right-0 -mt-52 lg:-mt-0 -mr-64">
      <div class="transform rotate-45 clip-path md:-mt-20">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mt-40 lg:mt-0 transform -rotate-45 h-full', 'placeholderClass' => 'mt-40 lg:mt-0 transform -rotate-45 h-full w-full'])
      </div>
    </div>
  </div>
  @endif
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap py-24 xl:pb-52">
      <div class="w-full md:w-1/2 mb-6 md:mb-0 lg:mt-16">
        <div class="max-w-sm">
            <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
                    </div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-(--b-heading) uppercase font-heading">{{ $data['subtitle'] }}</h2>
                    </div>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text'] }}</h2>
                    </div>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_2'] }}</h2>
                    </div>
                    @endif
                </div>
            </div>
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
        </div>
      </div>
      <div class="w-full md:w-1/2">
        <div class="flex flex-wrap h-full">
          <div class="hidden md:block w-full">
            <div class="flex items-center justify-end">
            </div>
          </div>
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="mt-4 md:mt-0 flex md:ml-auto items-end text-(--b-heading) hover:underline"><x-slot:after><svg class="mb-2" width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
