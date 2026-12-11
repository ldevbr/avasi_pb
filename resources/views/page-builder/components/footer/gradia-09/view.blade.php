<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mx-auto mb-16">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif
    @if ($elements['menu'])
    <ul class="flex flex-wrap justify-center -m-5 pb-8">
      @foreach ($pb->menu($data['menu']) as $link)
      <li class="p-5"><a href="{{ $link['href'] ?? '#' }}" class="font-heading text-base text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
      @endforeach
      </ul>
    @endif
    <div class="border-b border-(--b-text)/20"></div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <p class="text-(--b-text) text-center py-8 text-sm">{{ $data['copyright'] }}</p>
    @endif
  </div>
</div>
