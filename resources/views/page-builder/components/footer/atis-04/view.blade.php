<div class="overflow-x-clip">
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-background)">
    <div class="pb-container">
      <div class="mb-20 lg:mb-40 max-w-2xl mx-auto text-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-12 w-auto max-w-44 object-contain">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h2 class="mb-4 text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="mb-6 max-w-md mx-auto text-(--b-text)">{{ $data['extra_text'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
      <div class="relative flex flex-wrap justify-between">
        @if ($elements['menu'])
        <div class="w-full lg:w-1/3 mb-6">
          <ul class="flex flex-wrap justify-center">
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mr-6"><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-text) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
        </div>
        @endif
        @if ($elements['avatars'] && filled($data['avatars']))
        <div class="mb-6 w-full lg:w-auto lg:absolute lg:left-1/2 lg:transform lg:-translate-x-1/2 flex justify-center lg:space-x-4">
          @foreach ($data['avatars'] as $item)
          <span>
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
          </span>
          @endforeach
          </div>
        @endif
        @if ($elements['note'] && filled($data['note']))
        <div class="w-full lg:w-1/3 flex justify-center lg:justify-end">
          <span class="text-(--b-text)">{{ $data['note'] }}</span>
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
