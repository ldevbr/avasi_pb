<div class="overflow-x-clip">
  <nav>
    <div class="container mx-auto px-4">
      <div class="flex h-24 items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-5">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <div class="hidden lg:flex ml-auto mr-12 items-center">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="inline-block hover:underline mr-10" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group hidden lg:inline-flex py-4 px-8 items-center justify-center leading-none font-medium border"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
      </div>
    </div>
  </nav>
</div>
