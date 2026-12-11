<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center justify-between -m-2">
      <div class="w-auto p-2">
        <div class="flex flex-wrap items-center">
          <div class="w-auto">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
          </div>
        </div>
      </div>
      <div class="w-auto p-2">
        <div class="flex flex-wrap items-center">
          @if ($elements['menu'])
          <div class="w-auto hidden lg:block">
            <ul class="flex items-center mr-12">
              @foreach ($pb->menu($data['menu']) as $link)
              @continue (! $link['show_desktop'])
              <li class="mr-12 text-(--b-background) font-medium tracking-tighter"><a href="{{ $link['href'] ?? '#' }}" class="" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
          </div>
          @endif
          <div class="w-auto hidden lg:block">
            <div class="inline-block">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-8 py-4 tracking-tighter border-2'])</div>
          </div>
          <div class="w-auto lg:hidden">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
