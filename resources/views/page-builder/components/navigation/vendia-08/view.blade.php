<div class="relative overflow-x-clip">
  <nav class="relative px-6 lg:px-16">
    <div class="flex justify-between items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6 w-auto max-w-44 object-contain">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
        <li>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link inline-block'])</li>
        @if ($elements['secondary_button'])
        <li>@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn pb-btn-sm text-transparent bg-clip-text'])</li>
        @endif
        @if ($elements['link'])
        <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block'])</li>
        @endif
        @if ($elements['link_2'])
        <li>@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block'])</li>
        @endif
      </ul>
      <div class="hidden lg:inline-flex items-center">
        <span class="inline-block mr-6 text-(--b-heading) hover:text-(--b-accent)">
          <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.5 17.5L12.5 12.5M14.1667 8.33333C14.1667 11.555 11.555 14.1667 8.33333 14.1667C5.11167 14.1667 2.5 11.555 2.5 8.33333C2.5 5.11167 5.11167 2.5 8.33333 2.5C11.555 2.5 14.1667 5.11167 14.1667 8.33333Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        @if ($elements['note'] && filled($data['note']))
        <div class="relative group inline-flex items-center w-full h-14 px-5 py-3 text-center font-bold text-(--b-heading) transition duration-200 overflow-hidden">
          <div class="relative flex items-center justify-center">{{ $data['note'] }}</div>
        </div>
        @endif
      </div>
    @include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
  </nav>
</div>
