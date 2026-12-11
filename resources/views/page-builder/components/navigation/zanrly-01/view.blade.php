<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between px-6 border border-(--b-text)/20 rounded-full">
      <div class="w-auto">
        <div class="flex flex-wrap items-center">
          <div class="w-auto">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['menu'])
      <div class="w-auto">
        <div class="flex flex-wrap items-center">
          <div class="w-auto hidden lg:block">
            <ul class="flex items-center justify-center">
              @foreach ($pb->menu($data['menu']) as $link)
              @continue (! $link['show_desktop'])
              <li class="mr-9"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-sm font-bold text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
        </div>
      </div>
      @endif
      <div class="w-auto">
        <div class="flex flex-wrap items-center">
          <div class="w-auto hidden lg:block">
            <div class="flex flex-wrap -m-2">
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block w-full px-4 py-2.5 text-sm text-center font-bold'])</div>
              @if ($elements['secondary_button'])
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block w-full px-4 py-2.5 text-sm text-center font-bold'])</div>
              @endif
            </div>
          </div>
          <div class="w-auto lg:hidden">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
