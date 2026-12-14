<div class="relative overflow-hidden overflow-x-clip">
  <nav class="relative border-b">
    <div class="pb-container">
      <div class="flex justify-between">
        <div class="pr-14 py-8 lg:flex items-center lg:border-r">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        @if ($elements['menu'])
        <div class="hidden lg:block py-8 lg:absolute lg:top-1/2 lg:left-1/2 lg:transform lg:-translate-y-1/2 lg:-translate-x-1/2">
          <ul class="flex justify-center">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-12"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        <div class="hidden lg:flex items-center pl-16 border-l">
          <div class="flex items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])
            <span class="mx-2 text-(--b-heading)">/</span>
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])
            @endif
          </div>
        </div>
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
    </div>
  </nav>
</div>
