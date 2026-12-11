<div class="overflow-x-clip">
  <nav>
    <div class="flex px-4 md:px-14 items-center">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden lg:block">
        <ul class="flex items-center">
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
              <div class="py-4 px-6 bg-(--b-heading) rounded-lg border-2 border-(--b-background)/20 text-(--b-background)">@foreach ($pb->menu($data['menu']) as $link)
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
      @if ($elements['link_2'])
      <div class="hidden lg:block ml-auto">
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary relative group inline-flex h-12 w-24 items-center justify-center border overflow-hidden'])
      </div>
      @endif
    </div>
  </nav>
</div>
