<div class="overflow-x-clip">
  <nav class="relative">
    <div class="container mx-auto px-4 flex justify-between items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="lg:hidden">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center text-(--b-background) p-3'])
      </div>
      <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:mx-auto lg:items-center lg:w-auto lg:space-x-6">
        @if ($elements['secondary_button'])
        <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-background)'])</li>
        @endif
        <li class="text-(--b-background)/50">
          <svg class="w-4 h-4 current-fill" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
          </svg>
        </li>
        @if ($elements['link'])
        <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-sm text-(--b-background) font-bold'])</li>
        @endif
        <li class="text-(--b-background)/50">
          <svg class="w-4 h-4 current-fill" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
          </svg>
        </li>
        @if ($elements['link_2'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-background)'])</li>
        @endif
        <li class="text-(--b-background)/50">
          <svg class="w-4 h-4 current-fill" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
          </svg>
        </li>
        @if ($elements['link_3'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-background)'])</li>
        @endif
        <li class="text-(--b-background)/50">
          <svg class="w-4 h-4 current-fill" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
          </svg>
        </li>
        @if ($elements['link_4'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'text-sm text-(--b-text) hover:text-(--b-background)'])</li>
        @endif
      </ul>
      @if ($elements['link_5'])
      @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn-secondary hidden lg:inline-block lg:ml-auto lg:mr-3 py-2 px-6 text-sm font-bold border-2'])
      @endif
      @if ($elements['link_6'])
      @include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'pb-btn hidden lg:inline-block py-2 px-6 text-sm font-bold'])
      @endif
    </div>
  </nav>
</div>
