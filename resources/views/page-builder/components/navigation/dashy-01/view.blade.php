<div class="overflow-hidden overflow-x-clip">
  <nav class="flex items-center justify-between px-7">
    <div class="w-full xl:w-auto px-2 xl:mr-10">
      <div class="flex items-center justify-between">
        <span class="inline-flex items-center h-7">
        </span>
        </div>
    </div>
    @if ($elements['menu'])
    <div class="hidden xl:block w-full md:w-auto px-2 mr-auto">
      <ul class="flex items-center">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <li class="mr-10"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
    </div>
    @endif
    <div class="hidden xl:block w-full md:w-auto px-2">
      <div class="md:flex items-center">
        <div class="w-full md:w-auto mb-6 md:mb-0">
          <div class="flex flex-wrap items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link mr-7 px-2.5 py-1 focus:ring-4 focus:ring-(--b-accent) rounded-full'])
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mr-3 h-8 w-auto max-w-44 object-contain">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            <span>
              <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.6668 1L6.00016 5.66667L1.3335 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
        </div>
      </div>
    </div>
  @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'xl:hidden'])
</nav>
</div>
