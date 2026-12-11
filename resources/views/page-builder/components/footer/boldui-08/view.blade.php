<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex mb-6 flex-wrap items-center justify-between">
      <div class="w-full md:w-auto mb-8 md:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['menu'])
      <div class="w-full md:w-auto">
        <ul class="relative flex flex-wrap justify-center">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="w-1/2 sm:w-auto mb-4 md:mb-0 sm:mr-6 md:mr-16"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-heading) uppercase hover:underline font-heading" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-between">
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="w-full md:w-auto">
        <p class="text-(--b-text)">{{ $data['copyright'] }}</p>
      </div>
      @endif
      <div class="w-full md:w-auto mb-8 md:mb-0 order-first md:order-last">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
  </div>
</div>
