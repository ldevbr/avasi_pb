<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mt-2 mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-6">
        <div class="pb-card lg:pt-10 p-6 bg-(--b-surface) lg:text-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="inline-block mb-6 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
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
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full'])
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="pb-card p-6 bg-(--b-surface) lg:text-center">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="text-(--b-text)">{{ $data['note'] }}</h3>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <span class="inline-block mb-6">{{ $data['extra_text_3'] }}</span>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="mb-6 text-left text-lg">
            @foreach ($data['items_2'] as $item)
            <li class="mb-2 flex items-center">
              <svg class="mr-2 w-6 h-6 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <p>{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
