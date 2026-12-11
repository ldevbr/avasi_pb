<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-surface) radius-for-skewed">
    <div class="container px-4 mx-auto">
      <div class="mb-16 max-w-2xl mx-auto text-center">
        <div class="max-w-lg mx-auto">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-(--b-accent) font-bold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="inline-block py-1 px-1 bg-(--b-background) rounded-lg">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-1 text-sm py-2 px-4 shadow-sm font-bold'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-sm py-2 px-4 text-(--b-text) hover:text-(--b-heading) font-bold'])
          @endif
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="p-8 bg-(--b-background) shadow-sm rounded-sm text-center">
            @if ($elements['note'] && filled($data['note']))
            <h4 class="mb-2 text-2xl font-bold font-heading text-(--b-heading)">{{ $data['note'] }}</h4>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-6xl font-bold">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul class="my-6 text-(--b-text)">
              @foreach ($data['items'] as $item)
              <li class="mb-2">{{ $item['text'] }}</li>
              @endforeach
              </ul>
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block text-center py-2 px-4 w-full font-bold leading-loose'])
            @endif
          </div>
        </div>
        @foreach ($data['plans'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="p-8 bg-(--b-accent) shadow-sm rounded-sm text-center">
            <h4 class="mb-2 text-2xl font-bold text-(--b-button-text)">{{ $item['name'] }}</h4>
            <span class="text-6xl font-bold text-(--b-button-text)">{{ $item['price'] }}</span>
            <span class="hidden text-6xl font-bold text-(--b-button-text)">{{ $item['text'] }}</span>
            <span class="text-(--b-button-text) text-xs">{{ $item['period'] }}</span>
            <span class="hidden text-(--b-button-text) text-xs">{{ $item['extra_text'] }}</span>
            <ul class="my-6 text-(--b-button-text) text-center">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="mb-2">{{ $line }}</li>
              @endforeach
              </ul>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block text-center py-2 px-4 w-full font-bold leading-loose'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
