<div class="overflow-x-clip">
  <nav class="flex items-center bg-(--b-background) py-6 px-10 relative">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    <div class="xl:hidden">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'focus:outline-hidden text-(--b-accent) hover:text-(--b-accent)'])
    </div>
    @if ($elements['menu'])
    <ul class="hidden xl:flex mr-12">
      @foreach ($pb->menu($data['menu']) as $link)
      @continue (! $link['show_desktop'])
      <li><a href="{{ $link['href'] ?? '#' }}" class="text-lg mr-10 2xl:mr-16 font-extrabold hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
      @endforeach
      </ul>
    @endif
    @if ($elements['secondary_button'])
    <div class="hidden xl:flex items-center">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block py-4 px-6 text-center leading-6 text-lg font-extrabold border-3 shadow-sm'])</div>
    @endif
  </nav>
  <div class="hidden relative z-50">
  </div>
</div>
