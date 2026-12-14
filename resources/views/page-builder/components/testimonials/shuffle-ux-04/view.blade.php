<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 my-auto">
        <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['items'] && filled($data['items']))
          <div class="overflow-hidden">
          @foreach ($data['items'] as $item)
          <div>
              <p class="pb-heading">{{ $item['title'] }}</p>
              <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
              <h2 class="mb-10 text-(--b-heading)">{{ $item['extra_text'] }}</h2>
          </div>
          @endforeach
          </div>
          @endif
        <div class="flex items-center">
          <span class="hidden lg:block w-16 h-16 p-5 mr-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
            <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </span>
          <span class="hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
            <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </span>
        </div>
      </div>
      <div class="relative w-full lg:w-1/2 px-4 flex flex-wrap items-center justify-center mb-6 lg:mb-0">
        <div class="lg:hidden mb-12">
          <span class="w-14 h-14 p-3 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
            <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </span>
          <span class="w-14 h-14 p-3 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
            <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </span>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['images'] as $item)
                <div class="shrink-0 w-full p-5 snap-start">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'relative w-full lg:w-112 h-96 mx-auto pb-media'])
                </div>
                @endforeach
                </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
