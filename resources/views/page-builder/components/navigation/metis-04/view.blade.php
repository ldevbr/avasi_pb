<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <nav class="flex items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="ml-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-2 inline-block px-4 py-3 text-xs font-semibold leading-none border'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block px-4 py-3 text-xs font-semibold leading-none'])
        @endif
      </div>
    </nav>
  </div>
</div>
