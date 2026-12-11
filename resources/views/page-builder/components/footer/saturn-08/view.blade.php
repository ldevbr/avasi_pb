<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="pb-8 mb-15 border-b border-(--b-text)/20 items-center">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full lg:w-1/2 px-4 mb-4 lg:mb-0">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-15">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
          <div class="w-full lg:w-1/2 px-4">
            <div class="sm:flex -mb-4 items-center lg:justify-end">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="inline-block text-(--b-heading) mb-4 mr-8">{{ $data['subtitle'] }}</span>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative group inline-block w-full sm:w-auto py-3 px-5 mb-4 text-center text-sm font-semibold overflow-hidden'])
            </div>
          </div>
        </div>
      </div>
      @if ($elements['menu'])
      <div class="flex flex-wrap -mb-5 lg:-mx-6 items-center justify-center">
        @foreach ($pb->menu($data['menu']) as $link)
        <div class="px-6 mb-5"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-text) hover:text-(--b-heading)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></div>
        @endforeach
        </div>
      @endif
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="mt-15 text-center">
        <span class="text-(--b-text)">{{ $data['copyright'] }}</span>
      </div>
      @endif
    </div>
  </div>
</div>
