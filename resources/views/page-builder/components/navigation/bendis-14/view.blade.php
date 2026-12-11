<div class="px-4 lg:px-10 overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="relative">
      <div class="flex justify-between items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="lg:hidden">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 rounded-sm'])
        </div>
        @if ($elements['menu'])
        <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-10">
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-accent) font-semibold hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
        <div class="hidden lg:block">
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block px-8 text-(--b-accent) hover:text-(--b-accent) font-semibold'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block py-3 px-8 text-sm leading-normal uppercase font-semibold border-2'])
          @endif</div>
      </div>
    </nav>
  </div>
</div>
