<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-5 -px-4">
            <div class="w-auto">
                <div class="flex flex-wrap items-center">
                <div class="w-auto mr-14">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                </div>
                </div>
            </div>
            <div class="w-auto">
                <div class="flex items-center">
                </div>
            </div>
        </div>
        <div class="sm:max-w-xs">
          <nav class="relative z-10 px-9 pt-8 bg-(--b-background) h-full overflow-y-auto">
            <div class="flex flex-wrap h-full">
              <div class="w-full">
                <div class="flex items-center justify-between -m-2 mb-10">
                  @if ($elements['image'])
                  <div class="w-auto p-2">
                    <span class="inline-block">
                      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                    </span>
                  </div>
                  @endif
                  <div class="w-auto p-2">
                  </div>
                </div>
                @if ($elements['menu'])
                <div class="flex flex-col w-full">
                  <ul>
                    @foreach ($pb->menu($data['menu']) as $link)
                    @continue (! $link['show_desktop'])
                    <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="text-sm hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                    </ul>
                </div>
                @endif
              </div>
              <div class="flex flex-col justify-end w-full pb-8">
                <div class="flex flex-wrap">
                  <div class="w-full">
                    <div class="block">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-6 py-3 block text-center text-sm font-bold w-full mb-6'])
                        @if ($elements['copyright'] && filled($data['copyright']))
                        <p class="text-sm mb-4 text-center text-(--b-text)">{{ $data['copyright'] }}</p>
                        @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </nav>
        </div>
    </div>
</div>
