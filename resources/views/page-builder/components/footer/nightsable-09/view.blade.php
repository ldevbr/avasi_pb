<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-8 mb-16">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/5 p-8">
        <h3 class="mb-6 text-(--b-text) font-medium">{{ $item['text'] }}</h3>
        @if ($elements['menu'])
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-2.5"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-lg font-medium text-(--b-background) transition duration-300" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
      </div>
      @endforeach
      </div>
    @endif
    <div class="flex flex-wrap items-center justify-between -m-4">
      <div class="w-auto p-4">
        <div class="flex flex-wrap -m-4">
          <div class="w-auto p-4">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
          @if ($elements['copyright'] && filled($data['copyright']))
          <div class="w-auto p-4">
            <p class="font-medium text-(--b-background)/60">{{ $data['copyright'] }}</p>
          </div>
          @endif
        </div>
      </div>
      @if ($elements['menu_6'])
      <div class="w-auto p-4">
        <ul class="flex flex-wrap -m-5">
          @foreach ($pb->menu($data['menu_6']) as $link)
          <li class="p-5"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-medium text-(--b-text) hover:text-(--b-background) transition duration-300" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
    </div>
  </div>
</div>
