<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="flex justify-between items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="lg:hidden">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary flex items-center py-2 px-3 border'])
      </div>
      @if ($elements['menu'])
      <ul class="hidden lg:flex lg:items-center lg:w-auto lg:space-x-12">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
      @endif
      <div class="hidden lg:block">
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary mr-2 inline-block px-4 py-3 text-xs font-semibold leading-none border'])
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block px-4 py-3 text-xs font-semibold leading-none'])
        @endif</div>
    </nav>
  </div>
</div>
