<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav>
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
        <ul class="hidden lg:flex lg:ml-auto lg:mr-12 lg:items-center lg:w-auto lg:space-x-12">
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-heading) font-medium text-sm hover:text-(--b-accent)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
        @if ($elements['secondary_button'])
        <div class="hidden lg:block">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block py-3 px-8 text-sm leading-normal font-medium'])</div>
        @endif
      </div>
    </nav>
  </div>
</div>
