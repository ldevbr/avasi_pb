<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-3xl mx-auto mb-12 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mt-2 mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @foreach ($data['plans'] as $item)
    <div class="pb-card flex flex-wrap mb-6 p-6 bg-(--b-surface)">
      <div class="w-full lg:w-2/3 pt-6 pl-6">
        <div class="max-w-md">
          <h2 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h2>
          <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
        </div>
        <div class="max-w-lg">
          <ul class="flex flex-wrap mb-6 text-left text-base lg:text-lg">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="w-full lg:w-1/2 mb-2 flex items-center">
              <svg class="mr-2 w-6 h-6 text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <p>{{ $line }}</p>
            </li>
            @endforeach
            </ul>
        </div>
      </div>
      <div class="w-full lg:w-1/3">
        <div class="pb-card bg-(--b-background) h-full text-center p-6">
          <h3 class="text-(--b-heading)">{{ $item['extra_text'] }}</h3>
          <p class="mb-6 lg:mb-16 text-(--b-text)">{{ $item['extra_text_2'] }}</p>
          <div class="max-w-max mx-auto mb-6">
            <span class="pb-price block mb-8">{{ $item['price'] }}</span>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
          </div>
          <p class="text-(--b-text)">{{ $item['extra_text_3'] }}</p>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
