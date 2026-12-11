<div class="overflow-x-clip">
  <nav>
    <div class="container px-4 mx-auto">
      <div class="flex items-center justify-between">
        <div class="w-auto">
          <div class="flex flex-wrap items-center">
            <div class="w-auto mr-14">
              @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
              <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
              @else
              <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
              @endif
            </div>
            @if ($elements['menu'])
            <div class="w-auto hidden lg:block">
              <ul class="flex items-center">
                @foreach ($pb->menu($data['menu']) as $link)
                @continue (! $link['show_desktop'])
                <li class="font-heading mr-12 text-(--b-background) hover:text-(--b-background)"><a href="{{ $link['href'] ?? '#' }}" class="" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                @endforeach
                </ul>
            </div>
            @endif
          </div>
        </div>
        <div class="w-auto hidden lg:flex items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block mr-12 font-heading font-medium text-base text-(--b-background) hover:text-(--b-background)'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block py-4 px-8 font-heading font-medium text-base border'])
          @endif
        </div>
        <div class="w-auto lg:hidden">
        </div>
      </div>
    </div>
  </nav>
</div>
