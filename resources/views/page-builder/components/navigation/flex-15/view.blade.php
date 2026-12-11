<div class="overflow-x-clip">
  <nav class="flex justify-between p-6 px-4">
    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
    @else
    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
    @endif
    <div class="hidden xl:flex items-center">
      @if ($elements['menu'])
      <ul class="flex mr-12">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li class="mr-12"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-heading) font-medium" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-2 px-4 text-sm leading-5 font-medium'])
    </div>
  </nav>
</div>
