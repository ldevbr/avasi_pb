<div class="overflow-x-clip">
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-heading)/10 overflow-hidden">
    <div class="pb-container pb-6 lg:pb-16">
      <div class="flex flex-wrap justify-center lg:justify-between items-center text-center lg:text-left">
        <div class="w-full lg:w-4/5 mb-4 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        <div class="w-full lg:w-1/5">
        </div>
      </div>
    </div>
    <div class="relative flex">
      <div class="pb-container overflow-hidden">
        <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="inline-block whitespace-normal snap-start shrink-0">
                <div class="flex flex-wrap">
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="pb-card p-8 bg-(--b-heading) shadow-sm text-center text-(--b-background)">
                      <div class="bg-no-repeat bg-left-top">
                        <p class="pb-quote mb-8 text-(--b-background)">{{ $item['quote'] }}</p>
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-2 mx-auto w-12 h-12 rounded-full'])
                        <h4 class="pb-heading mb-1 text-(--b-background)">{{ $item['name'] }}</h4>
                        <p class="text-(--b-background)">{{ $item['role'] }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="pb-card p-8 bg-(--b-heading) shadow-sm text-center text-(--b-background)">
                      <div class="bg-no-repeat bg-left-top">
                        <p class="mb-8 text-(--b-background)">{{ $item['text'] }}</p>
                        @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'mb-2 mx-auto w-12 h-12 rounded-full'])
                        <h4 class="mb-1 text-(--b-background)">{{ $item['text_2'] }}</h4>
                        <p class="text-(--b-background)">{{ $item['text_3'] }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="pb-card p-8 bg-(--b-heading) shadow-sm text-center text-(--b-background)">
                      <div class="bg-no-repeat bg-left-top">
                        <p class="mb-8 text-(--b-background)">{{ $item['text_4'] }}</p>
                        @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'mb-2 mx-auto w-12 h-12 rounded-full'])
                        <h4 class="mb-1 text-(--b-background)">{{ $item['text_5'] }}</h4>
                        <p class="text-(--b-background)">{{ $item['text_6'] }}</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            @endforeach
            </div>
      </div>
    </div>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
