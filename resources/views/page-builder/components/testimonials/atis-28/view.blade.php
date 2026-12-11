<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-accent) radius-for-skewed overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 pb-6 lg:pb-16">
      <div class="flex flex-wrap justify-center lg:justify-between items-center text-center lg:text-left">
        <div class="w-full lg:w-4/5 mb-4 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-(--b-button-text) font-bold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="text-4xl lg:text-5xl font-bold text-(--b-button-text)">{{ $data['title'] }}</h2>
        </div>
        <div class="w-full lg:w-1/5">
        </div>
      </div>
    </div>
    <div class="relative flex">
      <div class="overflow-hidden max-w-6xl px-2 mx-auto">
        <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="inline-block whitespace-normal snap-start shrink-0">
                <div class="flex flex-wrap">
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-(--b-heading) rounded-sm shadow-sm text-center text-(--b-background)">
                      <div class="bg-no-repeat bg-left-top">
                        <p class="mb-8 text-(--b-background) leading-loose">{{ $item['quote'] }}</p>
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-2 mx-auto w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'mb-2 mx-auto w-12 h-12 rounded-full object-cover size-10'])
                        <h4 class="mb-1 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['name'] }}</h4>
                        <p class="text-(--b-background)">{{ $item['role'] }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-(--b-heading) rounded-sm shadow-sm text-center text-(--b-background)">
                      <div class="bg-no-repeat bg-left-top">
                        <p class="mb-8 text-(--b-background) leading-loose">{{ $item['text'] }}</p>
                        @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'mb-2 mx-auto w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'mb-2 mx-auto w-12 h-12 rounded-full object-cover size-10'])
                        <h4 class="mb-1 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['text_2'] }}</h4>
                        <p class="text-(--b-background)">{{ $item['text_3'] }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-(--b-heading) rounded-sm shadow-sm text-center text-(--b-background)">
                      <div class="bg-no-repeat bg-left-top">
                        <p class="mb-8 text-(--b-background) leading-loose">{{ $item['text_4'] }}</p>
                        @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'class' => 'mb-2 mx-auto w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'mb-2 mx-auto w-12 h-12 rounded-full object-cover size-10'])
                        <h4 class="mb-1 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['text_5'] }}</h4>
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
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
