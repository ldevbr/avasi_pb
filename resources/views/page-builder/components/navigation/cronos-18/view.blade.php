<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex items-center justify-between relative">
          <div class="w-auto">
            <div class="flex flex-wrap items-center">
              <div class="w-auto mr-14">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
              </div>
            </div>
          </div>
          @if ($elements['menu'])
          <div class="absolute left-1/2 transform -translate-x-1/2">
              <div class="flex flex-wrap items-center">
                <div class="w-auto hidden lg:block">
                  <ul class="flex items-center">
                    @foreach ($pb->menu($data['menu']) as $link)
                    @continue (! $link['show_desktop'])
                    <li class="mr-9 text-sm hover:text-(--b-background)"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                    </ul>
                </div>
              </div>
          </div>
          @endif
          <div class="w-auto">
            <div class="hidden lg:block">
                <div class="inline-block">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link px-6 py-3 mr-2'])
                    @if ($elements['secondary_button'])
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm'])
                    @endif
                </div>
            </div>
            </div>
        @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
    </div>
</div>
