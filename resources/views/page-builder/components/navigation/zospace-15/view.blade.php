<div class="px-4 lg:px-10 overflow-x-clip">
  <nav class="relative flex justify-between items-center">
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 hover:bg-(--b-surface) text-(--b-heading) rounded-sm'])
    <div class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-7">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
    </div>
    <div class="hidden lg:block">
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block mr-10 text-lg font-bold border-b'])
      @endif
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block px-12 py-4 font-bold border'])
      @endif</div>
  </nav>
</div>
