<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 px-4">
        <div class="max-w-sm flex items-center">
          <div class="h-40 clip-path-2 transform rotate-45">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-40 w-full transform -rotate-45 object-cover', 'placeholderClass' => 'h-40 w-full transform -rotate-45 object-cover'])
          </div>
          <h3 class="z-10 -ml-24 text-xl text-(--b-heading) font-heading">{{ $item['text'] }}</h3>
        </div>
      </div>
      @endforeach
      </div>
    @endif
    <div class="max-w-4xl mx-auto pt-20 pb-32">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
          <h2 class="text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
        </div>
        <div class="w-full md:w-1/2 px-4">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap items-center">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex w-full md:w-auto mb-6 lg:mb-0 md:mr-8 items-center justify-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
            @if ($elements['secondary_button'])
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center text-(--b-heading) hover:underline"><x-slot:after><svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  @if ($elements['images'] && filled($data['images']))
  <div class="relative flex h-40 md:h-80">
    @foreach ($data['images'] as $item)
    <div class="w-1/2 md:w-2/3">
      @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-full object-cover', 'placeholderClass' => 'h-full object-cover w-full'])
    </div>
    @endforeach
    </div>
  @endif
</div>
