<div class="overflow-x-clip">
  <div class="px-8">
    <div class="border-b-2 border-(--b-text)/20">
      <div class="flex flex-wrap justify-between -mx-4">
        <div class="w-full lg:w-auto px-4 mb-5 lg:mb-0">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h4 class="text-(--b-heading) mb-1">{{ $data['subtitle'] }}</h4>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-sm text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-auto px-4">
          <div class="flex flex-wrap items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-flex h-9 py-1 px-4 mb-2 mr-4 items-center text-center transition duration-200 rounded-lg'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary pb-btn-sm mb-2 mr-4'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn pb-btn-sm mb-2 mr-4'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn pb-btn-sm mb-2'])
            @endif
          </div>
        </div>
      @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
    </div>
  </div>
</div>
