<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="sm:flex items-center justify-between mb-16">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-xs lg:max-w-md mb-10 sm:mb-0">
        <h3 class="text-3xl font-medium text-(--b-background)">{{ $data['subtitle'] }}</h3>
      </div>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-col lg:flex-row sm:items-end">
        @foreach ($data['items'] as $item)
        <span class="inline-flex mb-4 lg:mb-0 lg:mr-4 py-2 px-3 w-36 justify-center items-center rounded-lg bg-(--b-background)/10">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mr-2.5 w-full', 'placeholderClass' => 'block mr-2.5 w-full aspect-[4/3]'])
          <div>
            <span class="block text-xs text-(--b-text)">{{ $item['title'] }}</span>
            <span class="block text-sm font-medium text-(--b-background)">{{ $item['text'] }}</span>
          </div>
        </span>
        @endforeach
        </div>
      @endif
    </div>
    <div class="pt-16 border-t-2 border-(--b-text)/20">
      <div class="flex flex-wrap items-end -mx-4">
        <div class="w-full md:w-2/5 px-4 mb-12">
          <div class="max-w-xs">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-background) tracking-tight mb-8">{{ $data['extra_text'] }}</p>
            @endif
            @if ($elements['copyright'] && filled($data['copyright']))
            <span class="text-(--b-text) tracking-tight">{{ $data['copyright'] }}</span>
            @endif
          </div>
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        <div class="w-full md:w-3/5 px-4">
          <div class="flex flex-wrap lg:flex-nowrap -mx-4">
            @foreach ($data['items_2'] as $item)
            <div class="w-auto mb-10 mr-10 xl:mr-24 px-4">
              <h4 class="text-xl font-medium text-(--b-background) tracking-tight mb-4">{{ $item['text'] }}</h4>
              @if ($elements['menu'])
              <ul>
                @foreach ($pb->menu($data['menu']) as $link)
                <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-background) tracking-tight" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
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
