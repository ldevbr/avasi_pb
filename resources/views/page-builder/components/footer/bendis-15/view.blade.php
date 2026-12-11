<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap justify-between items-center -mx-2">
      <div class="w-full lg:w-2/6 px-2">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="hidden lg:block text-sm text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-4/6 px-2">
        <div class="flex flex-wrap items-center justify-end">
          @if ($elements['menu'])
          <ul class="w-full lg:w-auto inline-flex flex-wrap mb-4 lg:mb-0 md:mr-6 lg:mr-16">
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mr-10 mb-2 md:mb-0"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-accent) hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mr-auto lg:mr-0 py-5 px-8 text-sm font-bold uppercase'])
        </div>
        @if ($elements['note'] && filled($data['note']))
        <p class="mt-6 lg:hidden text-sm text-(--b-text)">{{ $data['note'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
