<div class="overflow-x-clip">
  <nav>
    <div class="flex px-4 md:px-14 items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:flex items-center ml-auto">
        <div class="mr-12">
          <ul class="hidden xl:flex items-center">
            <li class="relative group mr-16">
              <span class="inline-block text-left text-base font-medium text-(--b-heading)">
                <div class="flex items-center">
                  @if ($elements['subtitle'] && filled($data['subtitle']))
                  <span class="mr-3">{{ $data['subtitle'] }}</span>
                  @endif
                  <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.332 0.999974L10.3887 0.0566406L6.66536 3.77997L5.9987 4.5L5.33203 3.77997L1.6087 0.0566402L0.665365 0.999974L5.9987 6.33331L11.332 0.999974Z" fill="currentColor"></path>
                  </svg>
                </div>
              </span>
              @if ($elements['menu'])
              <div class="hidden group-hover:block absolute z-20 bottom-0 left-0 w-52 pt-4 transform translate-y-full">
                <div class="py-4 px-6 bg-(--b-background) rounded-lg border-2 border-(--b-text)/20">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="block mb-2 text-xs" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
              </div>
              @endif
            </li>
            <li class="mr-16">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-base font-medium text-(--b-heading)'])</li>
            @if ($elements['secondary_button'])
            <li class="mr-16">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block text-base font-medium text-(--b-heading)'])</li>
            @endif
            @if ($elements['link'])
            <li>@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block text-base font-medium text-(--b-heading)'])</li>
            @endif
          </ul>
        </div>
        <div class="w-px h-12 mx-6 bg-(--b-surface)"></div>
        <span class="inline-flex mr-12 items-center">
          <div class="relative w-10 h-10 rounded-full mr-4">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            @endif
            @if ($elements['note'] && filled($data['note']))
            <div class="absolute bottom-0 right-0 -mr-px -mb-1 flex w-4 h-4 items-center justify-center rounded-full bg-(--b-accent) text-(--b-button-text) text-xs font-bold">{{ $data['note'] }}</div>
            @endif
          </div>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="font-medium">{{ $data['extra_text'] }}</span>
          @endif
        </span>
        @if ($elements['link_2'])
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn relative group inline-flex h-12 w-24 items-center justify-center font-semibold overflow-hidden'])
        @endif
      </div>
    </div>
  </nav>
</div>
