<nav class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex justify-between items-center">
      <span>
        <svg class="block text-(--b-background) w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </span>
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'block text-(--b-background) hover:text-(--b-background) focus:outline-hidden'])
    </div>
  </div>
  <div class="max-w-sm">
    <nav class="relative flex flex-col py-6 px-6 w-full h-full bg-(--b-background) border-r overflow-y-auto">
      @if ($elements['image'])
      <div class="flex items-center mb-8">
        <span class="mr-auto text-2xl font-semibold leading-none">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
        </span>
      </div>
      @endif
      @if ($elements['menu'])
      <div>
        <ul>
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="mb-1"><a href="{{ $link['href'] ?? '#' }}" class="block p-4 text-sm font-semibold text-(--b-heading) hover:bg-(--b-surface) rounded-sm" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="mt-auto">
        <div class="pt-6">
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block px-6 py-2 mb-3 text-sm text-center font-bold leading-loose border'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary block px-6 py-2 mb-2 text-sm text-center font-bold leading-loose border'])
          @endif</div>
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mt-6 mb-4 text-sm text-center text-(--b-text)">
          <span>{{ $data['copyright'] }}</span>
        </p>
        @endif
      </div>
    </nav>
  </div>
</nav>
