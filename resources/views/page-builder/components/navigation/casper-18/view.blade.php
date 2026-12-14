<div class="overflow-x-clip">
  <nav class="relative px-4 md:px-10 lg:px-32">
    <div class="pb-container">
      <div class="relative flex items-center justify-between">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="flex items-center justify-end">
          <div class="hidden lg:block mr-10">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-flex py-2 px-4 mr-4 items-center justify-center uppercase'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm'])
            @endif
          </div>
          </div>
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </div>
  </nav>
</div>
