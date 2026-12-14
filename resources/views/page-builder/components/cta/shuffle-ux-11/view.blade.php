<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-surface) snap-start">
        <svg class="text-(--b-text) hover:text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </span>
      <div class="overflow-hidden snap-start">
        <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['items'] && filled($data['items']))
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['items'] as $item)
            <div class="shrink-0 w-full p-5 snap-start">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    <h2 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h2>
                    <p class="mb-6 text-(--b-heading)">{{ $item['text'] }}</p>
                    @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])
                </div>
            </div>
            @endforeach
            </div>
            @endif
    </div>
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-surface) snap-start">
        <svg class="text-(--b-text) hover:text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </span>
    </div>
    <div class="w-full text-center">
      <span class="w-3 h-3 mr-2 rounded-full bg-(--b-surface) border border-(--b-text)/20"></span>
      <span class="w-3 h-3 mr-2 rounded-full border border-(--b-text)/20"></span>
      <span class="w-3 h-3 mr-2 rounded-full border border-(--b-text)/20"></span>
      <span class="w-3 h-3 rounded-full border border-(--b-text)/20"></span>
    </div>
  </div>
</div>
