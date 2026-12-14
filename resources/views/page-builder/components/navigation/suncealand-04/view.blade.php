<div class="overflow-x-clip">
  <nav>
    <div class="flex px-4 md:px-14 items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:block">
        <ul class="flex items-center">
          <li class="relative group mr-16">
            <div class="inline-block text-left text-base font-medium text-(--b-heading)">
              <div class="flex items-center">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="mr-3">{{ $data['subtitle'] }}</span>
                @endif
                <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M11.332 0.999974L10.3887 0.0566406L6.66536 3.77997L5.9987 4.5L5.33203 3.77997L1.6087 0.0566402L0.665365 0.999974L5.9987 6.33331L11.332 0.999974Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
          </li>
          <li class="mr-16">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])</li>
          @if ($elements['secondary_button'])
          <li class="mr-16">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])</li>
          @endif
          @if ($elements['link'])
          <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block'])</li>
          @endif
        </ul>
      </div>
      @if ($elements['link_2'])
      <div class="hidden lg:block ml-auto">
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary pb-btn-sm relative group w-24 overflow-hidden'])
      </div>
      @endif
      </div>
  </nav>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
