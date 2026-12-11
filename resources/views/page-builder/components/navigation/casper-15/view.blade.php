<div class="overflow-x-clip">
  <nav>
    <div class="container mx-auto px-4">
      <div class="relative flex items-center justify-between">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['image'])
        <div class="hidden lg:block absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
          <span class="inline-block">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-10', 'placeholderClass' => 'h-10 w-full'])
          </span>
        </div>
        @endif
        <div class="hidden lg:block">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-flex py-2 px-4 mr-4 items-center justify-center text-sm font-medium uppercase text-(--b-background) hover:text-(--b-accent)'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-flex h-11 py-2 px-4 items-center justify-center text-sm font-medium uppercase'])
          @endif
        </div>
      </div>
    </div>
  </nav>
</div>
