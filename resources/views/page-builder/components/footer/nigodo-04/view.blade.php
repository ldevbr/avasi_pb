<div class="overflow-x-clip">
  <div class="border-3 border-l-0 border-r-0 border-(--b-accent)">
    <div class="pb-16 border-b-3 border-(--b-accent)">
      <div class="container px-4 mx-auto text-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <div class="flex flex-wrap -mx-4 -mb-6 justify-center">
          @foreach ($pb->menu($data['menu']) as $link)
          <div class="w-full md:w-1/3 xl:w-auto px-4 mb-6 md:mr-10 2xl:mr-16"><a href="{{ $link['href'] ?? '#' }}" class="text-xl md:text-2xl font-extrabold hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></div>
          @endforeach
          </div>
        @endif
      </div>
    </div>
    @if ($elements['copyright'] && filled($data['copyright']))
    <div class="container px-4 pt-16 pb-24 mx-auto">
      <p class="text-center text-xl md:text-2xl font-extrabold">{{ $data['copyright'] }}</p>
    </div>
    @endif
  </div>
</div>
