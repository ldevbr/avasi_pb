<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-col lg:flex-row mb-10">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @if ($elements['menu'])
      <ul class="flex lg:flex-row items-center justify-center space-x-12">
        @foreach ($pb->menu($data['menu']) as $link)
        <li><a href="{{ $link['href'] ?? '#' }}" class="text-lg font-bold font-heading hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
      @endif
    </div>
    <div class="flex flex-col lg:flex-row items-center lg:justify-between">
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="text-xs text-(--b-text)">{{ $data['copyright'] }}</p>
      @endif
      @if ($elements['avatars'] && filled($data['avatars']))
      <div class="order-first lg:order-last -mx-2 mb-4 lg:mb-0">
        @foreach ($data['avatars'] as $item)
        <span class="inline-block px-2">
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
        </span>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
