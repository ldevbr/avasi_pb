<div class="overflow-x-clip">
  <nav class="py-4 bg-(--b-heading) text-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="relative flex items-center justify-between">
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
        </div>
        <div class="w-auto">
        </div>
        <div class="w-auto">
        </div>
      </div>
    </div>
  </nav>
  <div class="max-w-sm">
    <nav class="relative pt-7 pb-8 bg-(--b-background) h-full overflow-y-auto">
      <div class="flex flex-col px-6 h-full">
        @if ($elements['image'])
        <span class="inline-block ml-4 mb-7">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        </span>
        @endif
        @if ($elements['menu'])
        <ul class="w-full mb-auto pb-16">
          @foreach ($pb->menu($data['menu']) as $link)
          @continue (! $link['show_desktop'])
          <li><a href="{{ $link['href'] ?? '#' }}" class="font-heading block text-base font-medium py-4 px-6 hover:bg-(--b-accent)/10 rounded-xs" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
          @endforeach
          </ul>
        @endif
        <div class="w-full">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block w-full py-4 px-4 mb-4 text-center font-heading font-medium text-base border'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block w-full py-4 px-4 mb-8 text-center font-heading font-medium text-base border'])
          @endif
          @if ($elements['copyright'] && filled($data['copyright']))
          <p class="pl-2 text-sm">{{ $data['copyright'] }}</p>
          @endif
        </div>
      </div>
    </nav>
  </div>
</div>
