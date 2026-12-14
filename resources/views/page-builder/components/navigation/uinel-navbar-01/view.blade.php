<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      <div class="w-full md:w-auto px-4 mb-14 md:mb-0">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h2 class="text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-auto px-4">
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
