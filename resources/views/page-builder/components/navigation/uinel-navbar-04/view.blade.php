<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      <div class="w-full lg:w-auto px-4 mb-14 lg:mb-0">
        <div class="flex flex-wrap items-center">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mb-6 md:mb-0 mr-10">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          <div class="w-full md:w-auto">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h2 class="text-7xl md:text-8xl font-heading font-bold leading-relaxed text-(--b-heading)">{{ $data['subtitle'] }}</h2>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-text) leading-8">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-auto px-4">
        <div class="flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-8 mr-4 text-lg leading-6 font-medium tracking-tighter font-heading text-center'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block py-4 px-8 text-lg leading-6 font-medium tracking-tighter font-heading text-center'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
