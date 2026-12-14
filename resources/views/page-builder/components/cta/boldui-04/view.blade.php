<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
@if ($elements['items'] && filled($data['items']))
<div class="relative flex flex-wrap -mx-4 mb-16 lg:mb-12">
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <div class="transform rotate-45 w-96 h-96">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'transform -rotate-45 h-full w-full'])
        </div>
        <div class="lg:max-w-xs">
          <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
@endif
    <div class="relative">
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn w-full md:w-auto mb-4 md:mb-0 md:mr-8 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      @if ($elements['secondary_button'])
      <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-link inline-flex items-center"><x-slot:after><svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
      @endif
    </div>
  </div>
</div>
