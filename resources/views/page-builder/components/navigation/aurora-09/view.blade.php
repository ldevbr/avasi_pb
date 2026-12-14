<div class="overflow-x-clip">
  <nav>
    <div class="pb-container">
      <div class="relative flex h-24 items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="hidden lg:flex items-center">
          <div class="inline-block text-(--b-heading) hover:text-(--b-accent) mr-10">
            <div class="flex items-center">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="mr-3">{{ $data['subtitle'] }}</span>
              @endif
              <svg width="10" height="6" viewbox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
          </div>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block mr-10'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block mr-10'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block'])
          @endif
        </div>
        <div class="hidden lg:block ml-auto">
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary pb-btn-sm mr-4'])
          @endif
          @if ($elements['note'] && filled($data['note']))
          <div class="group inline-block justify-center p-1 text-center text-sm text-(--b-heading) font-semibold rounded-lg">
            <div class="inline-flex items-stretch h-10 p-0.5 rounded-lg bg-linear-to-b from-(--b-text) via-(--b-background) to-(--b-background) hover:to-(--b-background)">
              <div class="pb-card flex items-center px-4 bg-(--b-surface) transition duration-300">
                <span class="-mb-px">{{ $data['note'] }}</span>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </nav>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
