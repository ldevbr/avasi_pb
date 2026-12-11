<footer class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between">
      <div class="w-full lg:w-1/5 mb-6 lg:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['menu'])
      <div class="w-full lg:w-auto">
        <ul class="flex flex-wrap space-x-8 items-center">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-2 md:mb-0"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
    </div>
  </div>
  <div class="mt-16 mb-8 border-b border-(--b-text)/20"></div>
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between items-center">
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="w-full lg:w-auto mt-4 lg:mt-0 order-last lg:order-first text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
      @endif
      @if ($elements['avatars'] && filled($data['avatars']))
      <div class="order-first lg:order-last">
        @foreach ($data['avatars'] as $item)
        <span class="inline-block mr-8">
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
        </span>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</footer>
