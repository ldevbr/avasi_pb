<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="pb-8 mb-15 border-b border-(--b-text)/20 text-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-15 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['menu'])
      <div class="flex flex-wrap -mb-5 -mx-6 items-center justify-center">
        @foreach ($pb->menu($data['menu']) as $link)
        <div class="px-6 mb-5"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></div>
        @endforeach
        </div>
      @endif
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="mt-15 text-center">
        <span class="text-(--b-text)">{{ $data['copyright'] }}</span>
      </div>
      @endif
    </div>
  </div>
</div>
