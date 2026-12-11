<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative">
      @if ($elements['image'])
      <div class="absolute top-0 right-1/2 mt-20 sm:mt-0 w-full max-w-3xl transform translate-x-1/2 rotate-45 clip-path">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform -rotate-45 w-full', 'placeholderClass' => 'transform -rotate-45 w-full aspect-[4/3]'])
      </div>
      @endif
      <div class="relative max-w-6xl mx-auto lg:mt-20">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="block mb-4 md:absolute top-0 right-0 text-(--b-text) lg:text-lg font-semibold uppercase tracking-widest">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mb-6 md:mb-0 text-2xl sm:text-5xl md:text-6xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
  </div>
</div>
