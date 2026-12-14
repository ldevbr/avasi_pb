<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center justify-between">
      <div class="w-auto">
        <div class="flex flex-wrap items-center">
          <div class="w-auto pr-2 lg:pr-14">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
          @if ($elements['menu'])
          <div class="w-auto hidden lg:block">
            <ul class="flex items-center mr-8">
              @foreach ($pb->menu($data['menu']) as $link)
              @continue (! $link['show_desktop'])
              <li class="mr-14 font-medium text-(--b-heading) hover:text-(--b-heading) tracking-tight"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
        </div>
      </div>
      <div class="w-auto">
        <div class="flex flex-wrap items-center">
          <div class="w-auto hidden lg:block">
            <ul class="flex items-center mr-8">
              <li class="font-medium hover:text-(--b-background) tracking-tight">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])</li>
            </ul>
          </div>
          @if ($elements['secondary_button'])
          <div class="w-auto hidden lg:block">
            <div class="inline-block">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm'])</div>
          </div>
          @endif
          </div>
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
  </div>
</div>
