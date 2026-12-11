<div class="px-4 lg:px-10 overflow-x-clip">
  <nav class="relative flex justify-between items-center">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    <div class="lg:hidden">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 hover:bg-(--b-surface) text-(--b-heading) rounded-sm'])
    </div>
    @if ($elements['menu'])
    <div class="hidden lg:block absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
      <ul class="flex items-center space-x-16 text-lg font-bold">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li><a href="{{ $link['href'] ?? '#' }}" class="hover:underline" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
    </div>
    @endif
    @if ($elements['secondary_button'])
    <div class="hidden lg:block">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-12 py-4 font-bold border'])</div>
    @endif
  </nav>
</div>
