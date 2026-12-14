<div class="overflow-x-clip">
  <nav class="relative p-2">
    <div class="flex px-6 md:px-12 items-center relative rounded-full border border-(--b-text)/20">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:block ml-auto">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary pb-btn-sm relative group w-24 overflow-hidden'])
      </div>
    </div>
  </nav>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
