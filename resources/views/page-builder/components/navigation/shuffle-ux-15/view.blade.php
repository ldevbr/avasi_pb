<nav class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex justify-between items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="lg:hidden">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'block text-(--b-background) hover:text-(--b-background) focus:outline-hidden'])
      </div>
      @if ($elements['menu'])
      <ul class="hidden lg:flex ml-auto mr-10 items-center w-auto space-x-12">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-background) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
      @endif
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary hidden lg:block px-6 py-3 text-sm font-bold border'])
      @endif
    </div>
  </div>
</nav>
