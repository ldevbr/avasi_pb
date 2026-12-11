<div class="overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="relative flex flex-wrap -mx-4 mb-16 lg:mb-12">
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        @if ($elements['image'])
        <div class="transform rotate-45 clip-path-2 w-96 h-96">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform -rotate-45 h-full w-full', 'placeholderClass' => 'transform -rotate-45 h-full w-full'])
        </div>
        @endif
        <div class="lg:max-w-xs">
          <h3 class="mb-6 text-2xl text-(--b-heading) font-heading">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        @if ($elements['image_2'])
        <div class="transform rotate-45 clip-path-2 w-96 h-96">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'transform -rotate-45 h-full w-full', 'placeholderClass' => 'transform -rotate-45 h-full w-full'])
        </div>
        @endif
        <div class="lg:max-w-xs">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-6 text-2xl text-(--b-heading) font-heading">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        @if ($elements['image_3'])
        <div class="transform rotate-45 clip-path-2 w-96 h-96">
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'transform -rotate-45 h-full w-full', 'placeholderClass' => 'transform -rotate-45 h-full w-full'])
        </div>
        @endif
        <div class="lg:max-w-xs">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mb-6 text-2xl text-(--b-heading) font-heading">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
    <div class="relative">
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex w-full md:w-auto mb-4 md:mb-0 md:mr-8 items-center justify-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      @if ($elements['secondary_button'])
      <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center text-(--b-heading) hover:underline"><x-slot:after><svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
      @endif
    </div>
  </div>
</div>
