<div class="overflow-hidden overflow-x-clip">
  <div class="px-8">
    <div class="container mx-auto">
      <div class="flex items-center justify-between">
        <div class="w-auto">
          <div class="flex flex-wrap items-center">
            <div class="w-auto mr-14">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif</div>
          </div>
        </div>
        <div class="w-auto">
          <div class="flex flex-wrap items-center">
            @if ($elements['menu'])
            <div class="w-auto hidden lg:block">
              <ul class="flex items-center mr-10">
                @foreach ($pb->menu($data['menu']) as $link)
                @continue (! $link['show_desktop'])
                <li class="font-heading mr-9 text-(--b-background) hover:text-(--b-background) text-lg"><a href="{{ $link['href'] ?? '#' }}" class="" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                @endforeach
                </ul>
            </div>
            @endif
            <div class="w-auto lg:hidden">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
