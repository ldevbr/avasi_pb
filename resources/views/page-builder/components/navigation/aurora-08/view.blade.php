<div class="overflow-x-clip">
  <nav>
    <div class="container mx-auto px-4">
      <div class="relative flex h-24 items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden lg:flex items-center">
          <span class="inline-block text-(--b-background) hover:text-(--b-accent) mr-10">
            <div class="flex items-center">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="mr-3">{{ $data['subtitle'] }}</span>
              @endif
              <svg width="10" height="6" viewbox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
          </span>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) mr-10'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent) mr-10'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-(--b-background) hover:text-(--b-accent)'])
          @endif
        </div>
        <div class="hidden lg:block ml-auto">
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-flex items-center justify-center h-10 mr-4 px-4 text-center leading-loose text-sm text-(--b-background) hover:text-(--b-accent) font-semibold transition duration-200'])
          @endif
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn inline-flex items-center justify-center h-10 px-4 text-center leading-loose text-sm font-bold border'])
          @endif</div>
      </div>
    </div>
  </nav>
</div>
