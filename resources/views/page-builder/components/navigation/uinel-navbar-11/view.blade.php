<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      <div class="w-full lg:w-auto px-4 mb-14 lg:mb-0">
        <div class="flex flex-wrap items-center">
          <div class="pb-card flex items-center justify-center h-20 w-20 mb-6 md:mb-0 mr-12 md:mt-4 bg-(--b-background) shadow-xl">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12 w-auto max-w-44 object-contain">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
          <div class="w-full md:w-auto">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h2 class="text-(--b-heading)">{{ $data['subtitle'] }}</h2>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-auto px-4">
        <div class="flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm mr-4'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm'])
          @endif
        </div>
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
  </div>
</div>
