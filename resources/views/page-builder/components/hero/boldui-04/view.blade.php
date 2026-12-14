<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 left-0 -mt-40 ml-40 transform -translate-x-1/2 rotate-45">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-full transform -rotate-45 w-full'])
    </div>
  </div>
  @endif
  <div class="pb-container relative pb-24 md:pb-64">
    <div class="pb-container relative">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow block mb-4 md:absolute top-0 right-0 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-display mb-6 md:mb-0 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
    </div>
  </div>
  @if ($elements['items'] && filled($data['items']))
  <div class="relative">
    <div class="flex flex-wrap">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 px-px mb-px md:mb-0">
        <div class="flex justify-center items-center h-32 bg-(--b-background)/40 backdrop-filter backdrop-blur-xs">
          <div class="flex items-center text-sm">
            <span class="mr-2 text-(--b-heading) hover:underline">{{ $item['text'] }}</span>
            <svg width="17" height="9" viewbox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.51 3.26163H0.5V5.35394H12.51V8.4924L16.5 4.30778L12.51 0.123169V3.26163Z" fill="currentColor"></path>
            </svg>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
