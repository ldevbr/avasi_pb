<div class="overflow-x-clip">
  <nav class="relative z-50">
    <div class="container px-4 mx-auto">
      <div class="flex items-center relative">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div>
        </div>
        <div class="hidden lg:block ml-auto">
          <div class="flex items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block mr-9 text-sm font-semibold text-(--b-accent) hover:text-(--b-heading)'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn relative group inline-block py-3 px-4 text-sm font-semibold overflow-hidden'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </nav>
</div>
