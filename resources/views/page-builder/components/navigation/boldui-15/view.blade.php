<div class="relative overflow-hidden overflow-x-clip">
  <nav class="relative border-b">
    <div class="container mx-auto px-4">
      <div class="flex justify-between">
        <div class="pr-14 py-8 lg:flex items-center lg:border-r">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        @if ($elements['menu'])
        <div class="hidden lg:block py-8 lg:absolute lg:top-1/2 lg:left-1/2 lg:transform lg:-translate-y-1/2 lg:-translate-x-1/2">
          <ul class="flex justify-center">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-12"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        <div class="hidden lg:flex items-center pl-16 border-l">
          <div class="flex items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-sm text-(--b-heading) hover:underline font-heading'])
            @if ($elements['note'] && filled($data['note']))
            <span class="mx-2 text-(--b-heading)">{{ $data['note'] }}</span>
            @endif
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-sm text-(--b-heading) hover:underline font-heading'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </nav>
</div>
