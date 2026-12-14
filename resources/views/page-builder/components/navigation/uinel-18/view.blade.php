<div class="text-(--b-heading) font-heading font-medium relative overflow-x-clip">
  <nav class="flex justify-between px-6 lg:px-12">
    <div class="flex w-full items-center justify-between">
      <div class="flex items-center">
        <div class="hidden lg:block w-px h-8 bg-(--b-heading)/10 mx-8 md:ml-14 md:mr-12"></div>
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      <div class="hidden xl:flex items-center">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link flex items-center'])
        <div class="w-px h-8 bg-(--b-heading)/20 mx-9"></div>
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary pb-btn-sm'])
        @endif
      </div>
    </div>
  @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</nav>
</div>
