<div class="overflow-x-clip">
  <div class="relative px-6 lg:px-16">
    <nav class="relative py-8 bg-(--b-heading) text-(--b-background)">
      <div class="flex items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="lg:hidden ml-auto">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 text-(--b-background) hover:text-(--b-accent)'])
        </div>
        <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
          @if ($elements['secondary_button'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn relative inline-block font-bold text-transparent bg-clip-text'])
          </li>
          @endif
          @if ($elements['link'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
          @if ($elements['link_2'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
          @if ($elements['link_3'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
        </ul>
        <div class="hidden lg:inline-flex items-center ml-auto">
          <span class="inline-block mr-6 text-(--b-background) hover:text-(--b-accent)">
            <svg width="19" height="19" viewbox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.375 17.375L12.125 12.125M13.875 7.75C13.875 11.1327 11.1327 13.875 7.75 13.875C4.36726 13.875 1.625 11.1327 1.625 7.75C1.625 4.36726 4.36726 1.625 7.75 1.625C11.1327 1.625 13.875 4.36726 13.875 7.75Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['note'] && filled($data['note']))
          <span class="relative group inline-flex items-center w-full h-12 px-10 py-3 text-center font-bold text-(--b-background)/50 transition duration-200 overflow-hidden">
            <div class="relative flex items-center justify-center">{{ $data['note'] }}</div>
          </span>
          @endif
        </div>
      </div>
    </nav>
    @if ($elements['menu'])
    <div class="hidden absolute top-0 left-0 right-0 mt-28 pt-10 pb-10 px-6 lg:px-16 bg-(--b-heading) border-t border-(--b-background)/20 z-50 text-(--b-background)">
      <div class="flex flex-wrap -mx-4 -mb-8 justify-center">
        @foreach ($pb->menu($data['menu']) as $link)
        @continue (! $link['show_desktop'])
        <div class="w-1/3 xl:w-1/5 px-4 mb-8">
          <a href="{{ $link['href'] ?? '#' }}" class="group block" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
