<footer class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 mb-8 lg:mb-16">
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mt-5 mb-6 max-w-xs text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
        @endif
        @if ($elements['avatars'] && filled($data['avatars']))
        <div>
          @foreach ($data['avatars'] as $item)
          <span class="inline-block h-6 mr-8">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto size-10 rounded-full'])
          </span>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full lg:w-2/3 px-4">
        <div class="flex flex-wrap justify-between">
          @foreach ($data['items'] as $item)
          <div class="w-1/2 lg:w-1/4 mb-8 lg:mb-0">
            <h3 class="mb-6 text-lg font-bold font-heading text-(--b-heading)">{{ $item['text'] }}</h3>
            @if ($elements['menu'])
            <ul class="text-sm">
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
            @endif
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <div class="border-t border-(--b-text)/20 pt-8">
      <p class="lg:text-center text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
    </div>
    @endif
  </div>
</footer>
