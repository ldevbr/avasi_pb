<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 lg:w-5/12 p-6">
        <div class="flex flex-col justify-between h-full">
          <div>@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mb-16 h-8 w-auto max-w-44 object-contain">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
          @if ($elements['items_2'] && filled($data['items_2']))
          <div>
            @foreach ($data['items_2'] as $item)
            <p class="mb-4">{{ $item['text'] }}</p>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-2/12 p-6">
        <div class="h-full">
          <h3 class="text-sm mb-9 text-(--b-text) uppercase">{{ $item['text'] }}</h3>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
