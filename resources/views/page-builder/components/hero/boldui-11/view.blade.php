<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 right-0 -mt-52 lg:-mt-0 -mr-64">
      <div class="transform rotate-45 md:-mt-20">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mt-40 lg:mt-0 transform -rotate-45 h-full w-full'])
      </div>
    </div>
  </div>
  @endif
  <div class="pb-container relative">
    <div class="flex flex-wrap py-24 xl:pb-52">
      <div class="w-full md:w-1/2 mb-6 md:mb-0 lg:mt-16">
        <div class="max-w-sm">
            <div class="overflow-hidden">
                <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['items'] && filled($data['items']))
                    <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items'] as $item)
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h2 class="mb-10 text-(--b-heading) uppercase">{{ $item['text'] }}</h2>
                    </div>
                    @endforeach
                    </div>
                    @endif
            </div>
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
        </div>
      </div>
      <div class="w-full md:w-1/2">
        <div class="flex flex-wrap h-full">
          <div class="hidden md:block w-full">
            <div class="flex items-center justify-end">
            </div>
          </div>
          @if ($elements['secondary_button'])
          <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link mt-4 md:mt-0 flex md:ml-auto items-end"><x-slot:after><svg class="mb-2" width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
