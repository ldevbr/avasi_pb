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
  <div class="py-20 bg-(--b-surface)">
    <div class="pb-container">
      <div class="mb-16 max-w-2xl mx-auto text-center">
        <div class="max-w-lg mx-auto">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mb-2 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="pb-card inline-block py-1 px-1 bg-(--b-background)">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-1 shadow-sm'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link py-2 px-4'])
          @endif
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="pb-card p-8 bg-(--b-background) shadow-sm text-center">
            @if ($elements['note'] && filled($data['note']))
            <h4 class="mb-2 text-(--b-heading)">{{ $data['note'] }}</h4>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span>{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul class="my-6 text-(--b-text)">
              @foreach ($data['items'] as $item)
              <li class="mb-2">{{ $item['text'] }}</li>
              @endforeach
              </ul>
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn w-full'])
            @endif
          </div>
        </div>
        @foreach ($data['plans'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="pb-card p-8 bg-(--b-accent) shadow-sm text-center">
            <h4 class="pb-heading mb-2 text-(--b-button-text)">{{ $item['name'] }}</h4>
            <span class="pb-price text-(--b-button-text)">{{ $item['price'] }}</span>
            <span class="text-(--b-button-text)">{{ $item['text'] }}</span>
            <span class="text-sm text-(--b-button-text)">{{ $item['period'] }}</span>
            <span class="text-sm text-(--b-button-text)">{{ $item['extra_text'] }}</span>
            <ul class="my-6 text-(--b-button-text) text-center">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="mb-2">{{ $line }}</li>
              @endforeach
              </ul>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full'])
          </div>
        </div>
        @endforeach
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
