<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 mb-16">
      <div class="w-full lg:w-4/12 xl:w-5/12 px-4 mb-8 lg:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['menu'])
      <div class="w-full lg:w-8/12 xl:w-7/12 px-4">
        <ul class="flex flex-wrap -mb-2 items-center lg:justify-end">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mb-2 mr-14"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="w-full sm:w-1/2 px-4 mb-6 sm:mb-0">
        <span class="text-sm text-(--b-text)">{{ $data['copyright'] }}</span>
      </div>
      @endif
      @if ($elements['menu_2'])
      <div class="w-full sm:w-1/2 px-4 sm:text-right">
        <div class="-mb-2">@foreach ($pb->menu($data['menu_2']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="text-sm inline-block mb-2 mr-12 text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
      </div>
      @endif
    </div>
  </div>
</div>
