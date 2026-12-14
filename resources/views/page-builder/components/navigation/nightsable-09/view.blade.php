<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center justify-between">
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
      <div class="w-auto">
        <div class="flex flex-wrap items-center -m-2">
          @if ($elements['menu'])
          <div class="w-auto hidden lg:block lg:mr-16 p-2">
            <ul class="flex items-center">
              @foreach ($pb->menu($data['menu']) as $link)
              @continue (! $link['show_desktop'])
              <li class="mr-12 text-(--b-heading) font-medium tracking-tighter"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          <div class="w-auto hidden lg:block p-2">
            <div class="inline-block">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block px-8 py-4 focus:ring-4 focus:ring-(--b-accent) rounded-full transition duration-300'])</div>
          </div>
          @if ($elements['secondary_button'])
          <div class="w-auto hidden lg:block p-2">
            <div class="inline-block">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm'])</div>
          </div>
          @endif
          </div>
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
  </div>
</div>
