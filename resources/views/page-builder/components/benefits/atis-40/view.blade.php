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
      <div class="relative flex">
        <div class="hidden xl:absolute inset-y-0 left-0 -ml-6 xl:flex items-center">
        </div>
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['benefits'] as $item)
                <div class="inline-block w-full whitespace-normal relative overflow-hidden snap-start shrink-0">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                      @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'md:max-w-xl xl:max-w-4xl mx-auto relative pb-media w-full aspect-[4/3] max-h-[40rem]'])
                      <div class="xl:hidden mt-12 text-center">
                      </div>
                      <div class="pb-card xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 bg-(--b-background) border-(--b-text)/20 shadow-sm text-center">
                        <span class="pb-heading text-(--b-accent)">{{ $item['title'] }}</span>
                        <h2 class="text-(--b-heading)">{{ $item['text'] }}</h2>
                        <p class="max-w-xs mx-auto text-(--b-text)">{{ $item['extra_text'] }}</p>
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
        <div class="hidden xl:absolute inset-y-0 right-0 -mr-8 xl:flex items-center">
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
