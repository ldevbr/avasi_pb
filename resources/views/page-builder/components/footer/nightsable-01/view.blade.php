<div class="overflow-hidden overflow-x-clip">
  <div class="py-14 bg-(--b-heading) rounded-b-4xl text-(--b-background)"></div>
  <div class="py-24">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap justify-center -m-8 mb-28">
        <div class="w-full md:w-1/2 lg:w-4/12 p-8">
          <div class="md:max-w-xs">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mb-7">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full md:w-1/2 lg:w-2/12 p-8">
          <h3 class="mb-6 text-lg text-(--b-heading) font-medium">{{ $item['text'] }}</h3>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-2.5"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-lg font-medium text-(--b-text) hover:text-(--b-heading) transition duration-300" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
        @endforeach
        @endif
        @if ($elements['items_2'] && filled($data['items_2']))
        <div class="w-full md:w-1/2 lg:flex-1 p-8">
          <div class="flex flex-wrap -m-2">
            @foreach ($data['items_2'] as $item)
            <div class="w-full p-2">
              <span class="block py-5 px-8 bg-(--b-background) rounded-full">
                <div class="flex flex-wrap items-center -m-2">
                  <div class="w-auto p-2">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  </div>
                  <div class="flex-1 p-2">
                    <p class="text-(--b-heading)">{{ $item['text'] }}</p>
                  </div>
                </div>
              </span>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap justify-between -m-2">
        @if ($elements['copyright'] && filled($data['copyright']))
        <div class="w-auto p-2">
          <p class="inline-block text-sm font-medium text-(--b-heading)/60">{{ $data['copyright'] }}</p>
        </div>
        @endif
        @if ($elements['menu_3'])
        <div class="w-auto p-2">
          <div class="flex flex-wrap items-center -m-2 sm:-m-7">
            @foreach ($pb->menu($data['menu_3']) as $link)
            <div class="w-auto p-2 sm:p-7"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-sm text-(--b-heading)/60 font-medium transition duration-300" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
