<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap justify-between -m-8">
          @foreach ($data['items'] as $item)
          <div class="w-auto p-8">
            <h3 class="mb-9 text-(--b-heading)">{{ $item['text'] }}</h3>
            @if ($elements['menu'])
            <ul>
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-6 text-(--b-heading) tracking-tight"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-text) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
            @endif
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
