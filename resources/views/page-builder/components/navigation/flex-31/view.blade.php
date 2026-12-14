<div class="overflow-hidden min-h-full overflow-x-clip">
  <div class="relative z-50 flex items-center justify-between xl:hidden bg-(--b-background) border-b border-(--b-text)/20 px-8 py-5 -mx-3">
    <div class="w-auto px-3">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
    </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
  <div class="xl:ml-24"></div>
</div>
