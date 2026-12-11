<div class="overflow-x-clip">
  <div class="pt-20 pb-8 md:pb-20 border-t border-b">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap items-center justify-between">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['menu'])
        <div class="w-full lg:w-auto">
          <ul class="flex flex-wrap">
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="w-full sm:w-auto mb-4 md:mb-0 sm:mr-6 md:mr-16"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-heading) uppercase hover:underline font-heading" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="pt-8 md:pt-20 pb-20 border-b">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap justify-between">
        @if ($elements['logos'] && filled($data['logos']))
        <div class="w-full md:w-auto mb-8 md:mb-0">
          <div class="flex flex-wrap">
            @foreach ($data['logos'] as $item)
            <span class="mr-8">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
            </span>
            @endforeach
            </div>
        </div>
        @endif
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
