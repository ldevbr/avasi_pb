<div class="overflow-x-clip">
  <nav class="relative px-4 md:px-10 lg:px-32">
    <div class="container mx-auto px-4">
      <div class="relative flex items-center justify-between">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="flex items-center justify-end">
          <div class="hidden lg:block mr-10">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-flex py-2 px-4 mr-4 items-center justify-center text-sm font-medium uppercase text-(--b-accent) hover:text-(--b-accent)'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-flex h-11 py-2 px-4 items-center justify-center text-sm font-medium uppercase'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </nav>
</div>
