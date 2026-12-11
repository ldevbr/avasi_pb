<div class="px-4 lg:px-10 overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="relative">
      <div class="flex justify-between items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <div class="hidden lg:block">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="inline-block px-4 text-(--b-heading) hover:text-(--b-accent) font-semibold" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
    </nav>
  </div>
</div>
