<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative">
      @if ($elements['image'])
      <div class="absolute top-0 right-1/2 mt-20 sm:mt-0 w-full max-w-3xl transform translate-x-1/2 rotate-45">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'transform -rotate-45 w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="pb-container relative lg:mt-20">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow block mb-4 md:absolute top-0 right-0 text-(--b-text)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-display mb-6 md:mb-0 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
  </div>
</div>
