<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm text-(--b-background) uppercase">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-6 text-lg text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-6 text-lg pb-2 border-b-4'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-lg border-b-4 border-transparent pb-2'])
      @endif
    </div>
    <div class="flex flex-wrap items-center -mx-4 -mb-6 lg:mb-0">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-6 lg:mb-0">
        <div class="p-12 bg-(--b-surface) rounded-sm lg:text-center">
          <h3 class="text-2xl font-bold text-(--b-text)">{{ $item['name'] }}</h3>
          <span class="inline-block mb-6 text-6xl font-bold font-heading">{{ $item['price'] }}</span>
          <ul class="mb-6 text-left text-lg">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="mb-2 flex items-center">
              <svg class="mr-2 w-6 h-6 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <p>{{ $line }}</p>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary block py-2 w-full text-center font-semibold'])
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3 px-4 mb-6 lg:mb-0">
        <div class="p-12 bg-(--b-surface) rounded-sm lg:text-center">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="text-2xl font-bold text-(--b-background)">{{ $data['note'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="inline-block mb-6 text-6xl font-bold text-(--b-background)">{{ $data['extra_text'] }}</span>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-6 text-left text-lg">
            @foreach ($data['items'] as $item)
            <li class="mb-2 flex items-center">
              <svg class="mr-2 w-6 h-6 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <p class="text-lg text-(--b-background)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary block py-2 w-full text-center font-semibold'])
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
