<div class="relative overflow-hidden overflow-x-clip">
  <nav class="relative border-b">
    <div class="pb-container">
      <div class="flex justify-between">
        <div class="pr-14 flex items-center lg:border-r">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        <div class="hidden lg:flex items-center py-8 pl-16 border-l">
          <div class="flex items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])
            <span class="mx-2 text-(--b-heading)">/</span>
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])
            @endif
          </div>
        </div>
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </div>
  </nav>
</div>
