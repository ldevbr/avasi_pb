<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 left-0 -mt-40 ml-40 transform -translate-x-1/2 rotate-45 clip-path">
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-full transform -rotate-45 object-cover', 'placeholderClass' => 'h-full transform -rotate-45 object-cover w-full'])
    </div>
  </div>
  @endif
  <div class="relative container mx-auto px-4 pb-24 md:pb-64">
    <div class="relative max-w-6xl mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="block mb-4 md:absolute top-0 right-0 text-(--b-text) lg:text-lg font-semibold uppercase tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mb-6 md:mb-0 text-2xl sm:text-4xl md:text-6xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
    </div>
  </div>
  @if ($elements['items'] && filled($data['items']))
  <div class="relative">
    <div class="flex flex-wrap">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 px-px mb-px md:mb-0">
        <span class="flex justify-center items-center h-32 bg-(--b-background)/40 backdrop-filter backdrop-blur-xs">
          <div class="flex items-center text-sm">
            <span class="mr-2 text-(--b-heading) font-medium hover:underline font-heading">{{ $item['text'] }}</span>
            <svg width="17" height="9" viewbox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.51 3.26163H0.5V5.35394H12.51V8.4924L16.5 4.30778L12.51 0.123169V3.26163Z" fill="currentColor"></path>
            </svg>
          </div>
        </span>
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
