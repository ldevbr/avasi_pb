<div class="relative overflow-hidden overflow-x-clip">
  <nav class="relative bg-transparent border-b">
    <div class="container mx-auto px-4">
      <div class="flex justify-between">
        <div class="pr-14 py-8 lg:border-r">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        <div class="flex items-center pl-16 py-8 lg:border-l">
        </div>
      </div>
    </div>
  </nav>
  <div class="max-w-sm">
    <nav class="relative flex flex-col py-8 px-10 w-full h-full bg-(--b-background) border-r overflow-y-auto">
      @if ($elements['image'])
      <span class="inline-block text-xl text-(--b-heading) font-medium font-heading mb-16 md:mb-32">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
      </span>
      @endif
      @if ($elements['menu'])
      <ul class="mb-32">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li class="mb-10">
          <a href="{{ $link['href'] ?? '#' }}" class="flex items-center" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
        </li>
        @endforeach
        </ul>
      @endif
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn flex mb-8 items-center justify-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      @if ($elements['secondary_button'])
      <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex mb-10 items-center text-(--b-heading) hover:underline"><x-slot:after><svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
      @endif
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
      @endif
    </nav>
  </div>
</div>
