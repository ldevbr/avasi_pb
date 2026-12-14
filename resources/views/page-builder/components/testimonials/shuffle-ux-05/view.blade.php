<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center justify-between overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 mr-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface) snap-start">
        <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </span>
      <div class="overflow-hidden snap-start">
          <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
              <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 w-full p-5 snap-start">
                  <div class="max-w-2xl mx-auto text-center">
                    <span class="pb-heading text-(--b-heading) uppercase">{{ $item['name'] }}</span>
                    <h2 class="mt-2 mb-6 text-(--b-heading)">{{ $item['role'] }}</h2>
                    <p class="pb-quote mb-6 text-(--b-text)">{{ $item['quote'] }}</p>
                    @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-2 mx-auto h-16 w-16 rounded-full'])
                    <p>{{ $item['text'] }}</p>
                    <p class="text-(--b-text)">{{ $item['text_2'] }}</p>
                  </div>
              </div>
              @endforeach
              </div>
          <div class="flex justify-center lg:hidden mt-8">
            <span class="w-14 h-14 p-3 mr-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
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
      </div>
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface) snap-start">
        <svg class="text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </span>
    </div>
  </div>
</div>
