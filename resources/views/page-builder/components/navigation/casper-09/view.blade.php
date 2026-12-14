<div class="overflow-x-clip">
  <nav>
    <div class="pb-container">
      <div class="relative flex items-center justify-between">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="hidden xl:block">
          <div class="group relative inline-flex mr-6 xl:mr-10 items-center justify-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link uppercase'])
          </div>
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-flex mr-6 xl:mr-10 items-center justify-center uppercase'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-flex mr-6 xl:mr-10 items-center justify-center uppercase'])
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-flex items-center justify-center uppercase'])
          @endif
        </div>
        @if ($elements['image'])
        <div class="hidden lg:block absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
          <span class="inline-block">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-10 w-full'])
          </span>
        </div>
        @endif
        <div class="hidden lg:block">
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link inline-flex py-2 px-4 mr-4 items-center justify-center uppercase'])
          @endif
          @if ($elements['link_4'])
          @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn pb-btn-sm'])
          @endif</div>
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </div>
  </nav>
</div>
