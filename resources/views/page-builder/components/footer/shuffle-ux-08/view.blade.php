<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-4 lg:mb-0">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="hidden lg:block mt-3 text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-1/2 px-4 flex flex-wrap items-center lg:justify-end">
        @if ($elements['menu'])
        <ul class="w-full lg:w-auto inline-flex flex-wrap mb-4 lg:mb-0 lg:mr-12">
          @foreach ($pb->menu($data['menu']) as $link)
          <li class="mr-6 mb-2 md:mb-0"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2 text-sm font-bold leading-loose'])
      </div>
    </div>
    @if ($elements['note'] && filled($data['note']))
    <p class="mt-6 lg:hidden text-sm text-(--b-text)">{{ $data['note'] }}</p>
    @endif
  </div>
</div>
