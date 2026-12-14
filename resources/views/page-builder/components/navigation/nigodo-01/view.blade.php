<div class="overflow-x-clip">
  <nav class="flex justify-between items-center px-10 relative">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    @if ($elements['menu'])
    <ul class="hidden xl:flex">
      @foreach ($pb->menu($data['menu']) as $link)
      @continue (! $link['show_desktop'])
      <li><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link mr-10 2xl:mr-16" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
      @endforeach
      </ul>
    @endif
    @if ($elements['image'])
    <ul class="hidden xl:block absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
      <span class="text-lg font-bold">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-8 w-full'])
      </span>
    </ul>
    @endif
    <div class="hidden xl:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block mr-6'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm shadow-sm'])
      @endif
    </div>
  @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'xl:hidden'])
</nav>
</div>
