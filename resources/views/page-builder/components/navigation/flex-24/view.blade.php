<div class="overflow-x-clip">
  <nav class="flex justify-between p-6 px-4">
    <div class="flex justify-between items-center w-full">
      @if ($elements['menu'])
      <div class="hidden xl:flex w-1/3">
        <ul class="flex w-full">
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li class="mr-12"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-heading) font-medium" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
      </div>
      @endif
      <div class="w-auto xl:w-1/3">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      <div class="hidden xl:block w-1/2 xl:w-1/3">
        <div class="flex items-center justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block py-2 px-4 mr-2 leading-5 text-(--b-text) hover:text-(--b-heading) bg-transparent font-medium rounded-md'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block py-2 px-4 text-sm leading-5 font-medium'])
          @endif
        </div>
      </div>
    </div>
  </nav>
</div>
