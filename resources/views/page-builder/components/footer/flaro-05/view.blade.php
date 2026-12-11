<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="flex flex-wrap justify-between -m-8">
      <div class="w-full sm:w-1/2 lg:w-2/12 p-8">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-2/12 p-8">
        <h3 class="mb-6 font-semibold leading-normal text-(--b-heading)">{{ $item['text'] }}</h3>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-3.5"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text) font-medium leading-relaxed" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
