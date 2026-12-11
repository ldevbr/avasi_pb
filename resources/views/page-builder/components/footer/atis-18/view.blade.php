<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-heading) radius-for-skewed text-(--b-background)">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap">
        <div class="w-full lg:w-1/3 mb-16 lg:mb-0">
          @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
          <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="mb-3 h-12">
          @else
          <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
          @endif
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-4 max-w-sm text-(--b-background) leading-loose">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['avatars'] && filled($data['avatars']))
          <div>
            @foreach ($data['avatars'] as $item)
            <span class="inline-block w-10 mr-2 p-2 bg-(--b-heading) hover:bg-(--b-heading) rounded-sm text-(--b-background)">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto size-10 rounded-full'])
            </span>
            @endforeach
            </div>
          @endif
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-2/3 lg:pl-16 flex flex-wrap justify-between">
          @foreach ($data['items'] as $item)
          <div class="w-full md:w-1/3 lg:w-auto mb-16 md:mb-0">
            <h3 class="mb-6 text-2xl font-bold text-(--b-accent)">{{ $item['text'] }}</h3>
            @if ($elements['menu'])
            <ul>
              @foreach ($pb->menu($data['menu']) as $link)
              <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
              @endforeach
              </ul>
            @endif
          </div>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['copyright'] && filled($data['copyright']))
      <p class="lg:text-center text-sm text-(--b-background) border-t border-(--b-background)/20 pt-12 mt-16">{{ $data['copyright'] }}</p>
      @endif
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
