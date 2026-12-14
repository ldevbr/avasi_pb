<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="sm:flex items-center justify-between mb-16">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-xs lg:max-w-md mb-10 sm:mb-0">
        <h3 class="text-(--b-heading)">{{ $data['subtitle'] }}</h3>
      </div>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-col lg:flex-row sm:items-end">
        @foreach ($data['items'] as $item)
        <div class="pb-card inline-flex mb-4 lg:mb-0 lg:mr-4 py-2 px-3 w-36 justify-center items-center bg-(--b-background)/10">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mr-2.5 w-full aspect-[4/3] max-h-[40rem]'])
          <div>
            <span class="pb-heading block text-(--b-text)">{{ $item['title'] }}</span>
            <span class="text-sm block text-(--b-heading)">{{ $item['text'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
    <div class="pt-16 border-t-2 border-(--b-text)/20">
      <div class="flex flex-wrap items-end -mx-4">
        <div class="w-full md:w-2/5 px-4 mb-12">
          <div class="max-w-xs">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block h-8 w-auto max-w-44 object-contain">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-heading) mb-8">{{ $data['extra_text'] }}</p>
            @endif
            @if ($elements['copyright'] && filled($data['copyright']))
            <span class="text-(--b-text)">{{ $data['copyright'] }}</span>
            @endif
          </div>
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        <div class="w-full md:w-3/5 px-4">
          <div class="flex flex-wrap lg:flex-nowrap -mx-4">
            @foreach ($data['items_2'] as $item)
            <div class="w-auto mb-10 mr-10 xl:mr-24 px-4">
              <h4 class="text-(--b-heading) mb-4">{{ $item['text'] }}</h4>
              @if ($elements['menu'])
              <ul>
                @foreach ($pb->menu($data['menu']) as $link)
                <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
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
</div>
