<div class="overflow-hidden overflow-x-clip">
  <div class="flex items-center justify-between px-7 xl:px-40">
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto mr-14">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        @if ($elements['menu'])
        <div class="w-auto hidden lg:block">
          <ul class="flex items-center mr-16">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-9 font-medium text-(--b-heading) hover:text-(--b-heading)"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
      </div>
    </div>
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto hidden mr-5 lg:block">
          <div class="inline-block">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link py-3 px-5 w-full rounded-xl bg-transparent transition ease-in-out duration-200'])
          </div>
        </div>
        @if ($elements['secondary_button'])
        <div class="w-auto hidden lg:block">
          <div class="inline-block">
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm w-full ease-in-out'])
          </div>
        </div>
        @endif
        </div>
    </div>
  @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
</div>
