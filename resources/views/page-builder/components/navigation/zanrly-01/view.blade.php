<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center justify-between px-6 border border-(--b-text)/20 rounded-full">
      <div class="w-auto">
        <div class="flex flex-wrap items-center">
          <div class="w-auto">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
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
              <li class="mr-9"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-block" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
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
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary pb-btn-sm w-full'])</div>
              @if ($elements['secondary_button'])
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm w-full'])</div>
              @endif
            </div>
          </div>
          </div>
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
  </div>
</div>
