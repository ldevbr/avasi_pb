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
        <div class="hidden lg:flex mr-20 items-center">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="inline-block hover:underline mr-10" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
    </div>
  </nav>
</div>
