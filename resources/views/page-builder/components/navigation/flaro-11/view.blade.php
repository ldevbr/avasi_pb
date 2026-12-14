<div class="overflow-hidden overflow-x-clip">
  <div class="flex items-center justify-between px-7">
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
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto hidden lg:block">
          <ul class="flex items-center mr-16">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-9 font-medium text-(--b-heading) hover:text-(--b-heading)"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
      </div>
    </div>
    @endif
    <div class="w-auto">
      <div class="flex flex-wrap items-center">
        <div class="w-auto hidden lg:block">
          <div class="inline-block">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary pb-btn-sm w-full bg-transparent ease-in-out'])
          </div>
        </div>
        </div>
    </div>
  @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
</div>
