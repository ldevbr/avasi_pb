<div class="overflow-x-clip">
  <nav class="flex items-center px-10 relative">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    @if ($elements['menu'])
    <ul class="hidden xl:flex mr-12">
      @foreach ($pb->menu($data['menu']) as $link)
      @continue (! $link['show_desktop'])
      <li><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link mr-10 2xl:mr-16" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
      @endforeach
      </ul>
    @endif
    <div class="hidden xl:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm shadow-sm'])</div>
  </nav>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'xl:hidden'])
</div>
