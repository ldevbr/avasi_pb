<footer class="overflow-x-clip">
  <div class="container px-4 mx-auto text-center">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    @if ($elements['menu'])
    <ul class="my-6 flex flex-wrap space-x-8 items-center justify-center">
      @foreach ($pb->menu($data['menu']) as $link)
      <li class="mb-2 md:mb-0"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
      @endforeach
      </ul>
    @endif
    @if ($elements['avatars'] && filled($data['avatars']))
    <div>
      @foreach ($data['avatars'] as $item)
      <span class="inline-block mr-2 lg:mr-10">
        @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
      </span>
      @endforeach
      </div>
    @endif
  </div>
  <div class="mt-12 mb-8 border-b border-(--b-text)/20"></div>
  @if ($elements['copyright'] && filled($data['copyright']))
  <div class="container px-4 mx-auto">
    <p class="text-center text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
  </div>
  @endif
</footer>
