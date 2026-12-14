<div class="overflow-x-clip">
  <nav>
    <div class="pb-container">
      <div class="flex items-center justify-between relative">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif
        @if ($elements['menu'])
        <div class="hidden lg:block ml-14">
          <ul class="inline-flex">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-8"><a href="{{ $link['href'] ?? '#' }}" class="pb-nav-link inline-block" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        <div class="hidden lg:block ml-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block mr-8'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary pb-btn-sm'])
          @endif
        </div>
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => 'lg:hidden'])
</div>
    </div>
  </nav>
</div>
