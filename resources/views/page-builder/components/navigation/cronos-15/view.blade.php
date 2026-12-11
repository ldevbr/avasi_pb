<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between -px-4">
          <div class="w-auto">
            <div class="flex flex-wrap items-center">
              <div class="w-auto mr-14">
                @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
                @else
                <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                @endif
              </div>
              @if ($elements['menu'])
              <ul class="hidden lg:flex items-center">
                @foreach ($pb->menu($data['menu']) as $link)
                @continue (! $link['show_desktop'])
                <li class="mr-6"><a href="{{ $link['href'] ?? '#' }}" class="text-sm hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
          <div class="w-auto">
                <div class="hidden lg:block">
                    <div class="inline-block">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'px-6 py-3 text-sm font-bold text-(--b-accent) hover:underline mr-2'])
                        @if ($elements['secondary_button'])
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-6 py-3 text-sm font-bold'])
                        @endif
                    </div>
                </div>
                <div class="lg:hidden flex items-center">
                </div>
          </div>
        </div>
    </div>
</div>
