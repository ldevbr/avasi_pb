<div class="overflow-x-clip">
  <div class="relative px-6 lg:px-16">
    <nav class="relative">
      <div class="flex items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
          <li>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn pb-btn-sm relative text-transparent bg-clip-text'])
          </li>
          @if ($elements['secondary_button'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link relative group inline-block'])
          </li>
          @endif
          @if ($elements['link'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link relative group inline-block'])
          </li>
          @endif
          @if ($elements['link_2'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link relative group inline-block'])
          </li>
          @endif
        </ul>
        <div class="hidden lg:inline-flex items-center ml-auto">
          <span class="inline-block mr-6 text-(--b-heading) hover:text-(--b-accent)">
            <svg width="19" height="19" viewbox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.375 17.375L12.125 12.125M13.875 7.75C13.875 11.1327 11.1327 13.875 7.75 13.875C4.36726 13.875 1.625 11.1327 1.625 7.75C1.625 4.36726 4.36726 1.625 7.75 1.625C11.1327 1.625 13.875 4.36726 13.875 7.75Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['note'] && filled($data['note']))
          <div class="relative group inline-flex items-center w-full h-12 px-10 py-3 text-center font-bold text-(--b-heading) transition duration-200 overflow-hidden">
            <div class="relative flex items-center justify-center">{{ $data['note'] }}</div>
          </div>
          @endif
        </div>
      </div>
    </nav>
  </div>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
