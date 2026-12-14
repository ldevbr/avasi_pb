<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 left-0 -mt-40 ml-40 transform -translate-x-1/2 rotate-45">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-full transform -rotate-45 w-full'])
    </div>
  </div>
  @endif
  <div class="pb-container relative pb-24 lg:pb-64">
    <div class="pb-container relative">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow block mb-4 md:absolute top-0 right-0 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-display mb-6 md:mb-0 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn w-full md:w-auto mb-8 md:mb-0 md:mr-8 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
        @if ($elements['secondary_button'])
        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link inline-flex items-center"><x-slot:after><svg class="text-(--b-accent)" width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        @endif
      </div>
    </div>
  </div>
</div>
