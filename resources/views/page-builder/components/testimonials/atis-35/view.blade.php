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
      <div class="pb-container">
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <div class="pb-card mb-8 p-6 flex flex-wrap items-center bg-(--b-background) shadow-sm">
                      <div class="w-full lg:w-1/3">
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-5 lg:mb-0 w-full pb-media aspect-square'])
                      </div>
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          <p class="pb-quote mb-8 text-(--b-text)">{{ $item['quote'] }}</p>
                          <div class="flex items-center justify-between">
                            <div>
                              <h4 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h4>
                              <p class="text-(--b-accent)">{{ $item['role'] }}</p>
                            </div>
                            <span>
                              @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'h-6 aspect-square w-auto'])
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
        <div class="max-w-md mx-auto text-center">
        </div>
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
