<div class="overflow-x-hidden overflow-x-clip">
  <div class="border-t">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap -mx-4 mb-10 md:mb-0">
        <div class="w-full md:w-2/6 md:border-r md:border-(--b-text)/20 px-4">
          <div class="max-w-xs mx-auto py-20">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-xs text-(--b-heading) uppercase font-heading">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full md:w-4/6 px-4">
          <div class="md:py-20 px-8 lg:pl-20 lg:pr-10">
            <div class="flex flex-wrap -mx-4">
              @foreach ($data['items'] as $item)
              <div class="w-1/2 md:w-1/4 px-4 mb-12 md:mb-0">
                <h3 class="mb-8 text-sm text-(--b-heading) uppercase font-heading">{{ $item['text'] }}</h3>
                @if ($elements['menu'])
                <ul>
                  @foreach ($pb->menu($data['menu']) as $link)
                  <li class="mb-8"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                  @endforeach
                  </ul>
                @endif
              </div>
              @endforeach
              </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="border-t py-16">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <p class="mb-8 md:mb-0 text-(--b-text)">{{ $data['copyright'] }}</p>
        @endif
        @if ($elements['logos'] && filled($data['logos']))
        <div class="flex w-full md:w-auto">
          @foreach ($data['logos'] as $item)
          <span class="mr-8">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          </span>
          @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
