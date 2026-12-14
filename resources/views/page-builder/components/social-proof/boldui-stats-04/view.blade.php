<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-10 max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-6 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['stats'] && filled($data['stats']))
    <div class="flex flex-wrap -mx-4 mb-20">
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4">
        <div class="text-center">
          <div class="relative h-40 flex items-center justify-center">
            <h3 class="pb-stat relative text-(--b-accent)">{{ $item['value'] }}</h3>
          </div>
          <p class="text-sm md:px-20 uppercase text-(--b-text)">{{ $item['label'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
    <div class="text-center">
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
    </div>
  </div>
</div>
