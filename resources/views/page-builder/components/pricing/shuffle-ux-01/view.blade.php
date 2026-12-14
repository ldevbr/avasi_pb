<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-2 mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-6'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link border-b-4 border-transparent pb-2'])
      @endif
    </div>
    <div class="flex flex-wrap items-center -mx-4 -mb-6 lg:mb-0">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-6 lg:mb-0">
        <div class="pb-card p-12 bg-(--b-surface) lg:text-center">
          <h3 class="pb-heading text-(--b-text)">{{ $item['name'] }}</h3>
          <span class="pb-price inline-block mb-6">{{ $item['price'] }}</span>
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
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full'])
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3 px-4 mb-6 lg:mb-0">
        <div class="pb-card p-12 bg-(--b-surface) lg:text-center">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="text-(--b-heading)">{{ $data['note'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="inline-block mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</span>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-6 text-left text-lg">
            @foreach ($data['items'] as $item)
            <li class="mb-2 flex items-center">
              <svg class="mr-2 w-6 h-6 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <p class="text-(--b-heading)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary w-full'])
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
