<div class="relative overflow-hidden overflow-x-clip">
  <div class="pt-20 pb-8 md:pb-24 border-t border-b">
    <div class="relative container mx-auto px-4">
      <div class="relative text-center mb-24">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
      </div>
      @if ($elements['menu'])
      <ul class="relative flex flex-wrap justify-center">
        @foreach ($pb->menu($data['menu']) as $link)
        <li class="w-1/2 sm:w-auto mb-4 md:mb-0 sm:mr-6 md:mr-16"><a href="{{ $link['href'] ?? '#' }}" class="text-sm text-(--b-heading) uppercase hover:underline font-heading" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
        @endforeach
        </ul>
      @endif
    </div>
  </div>
  <div class="relative bg-(--b-background) py-20">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mb-8 md:mb-0 text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <div class="w-full md:w-auto">
          <div class="flex flex-wrap">
            @foreach ($data['logos'] as $item)
            <span class="mr-8">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
            </span>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
