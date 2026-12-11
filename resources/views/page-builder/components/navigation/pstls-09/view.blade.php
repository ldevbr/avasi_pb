<div class="overflow-x-clip">
  <nav>
    <div class="container px-4 mx-auto">
      <div class="flex items-center justify-between relative">@if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
<img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
@else
<span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
@endif
        @if ($elements['menu'])
        <div class="hidden lg:block ml-14">
          <ul class="inline-flex">
            @foreach ($pb->menu($data['menu']) as $link)
            @continue (! $link['show_desktop'])
            <li class="mr-8"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-bold text-(--b-background) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        <div class="hidden lg:block ml-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block mr-8 font-bold text-(--b-background) hover:text-(--b-background)'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-8 py-3 font-bold'])
          @endif
        </div>
      </div>
    </div>
  </nav>
</div>
