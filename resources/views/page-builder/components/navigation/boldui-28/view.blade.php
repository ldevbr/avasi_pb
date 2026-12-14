<div class="relative overflow-hidden overflow-x-clip">
  <nav class="relative border-b">
    <div class="pb-container">
      <div class="flex justify-between">
        <div class="pr-14 flex items-center lg:border-r">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        @if ($elements['menu'])
        <div class="hidden lg:block ml-auto mr-10 py-8">
          <ul class="flex items-center">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-12"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        <div class="hidden lg:flex items-center">
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn pb-btn-sm transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
        </div>
        @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
    </div>
  </nav>
</div>
