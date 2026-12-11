<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-background) radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="relative flex">
        <div class="hidden xl:absolute inset-y-0 left-0 -ml-6 xl:flex items-center">
        </div>
        <div class="overflow-hidden">
            <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="inline-block w-full whitespace-normal relative overflow-hidden snap-start shrink-0">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                      @if ($elements['image'])
                      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded-sm w-full', 'placeholderClass' => 'md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded-sm w-full aspect-[4/3]'])
                      @endif
                      <div class="xl:hidden mt-12 text-center">
                      </div>
                      <div class="xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 rounded-sm bg-(--b-background) border-(--b-text)/20 shadow-md text-center">
                        @if ($elements['badge'] && filled($data['badge']))
                        <span class="font-bold text-(--b-accent)">{{ $data['badge'] }}</span>
                        @endif
                        <h2 class="text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="max-w-xs mx-auto text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
                        @endif
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal relative overflow-hidden snap-start shrink-0">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                      @if ($elements['image_2'])
                      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded-sm w-full', 'placeholderClass' => 'md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded-sm w-full aspect-[4/3]'])
                      @endif
                      <div class="xl:hidden mt-12 text-center">
                      </div>
                      <div class="xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 rounded-sm bg-(--b-background) border-(--b-text)/20 shadow-md text-center">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <span class="font-bold text-(--b-accent)">{{ $data['extra_text'] }}</span>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <h2 class="text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <p class="max-w-xs mx-auto text-(--b-text) leading-loose">{{ $data['extra_text_3'] }}</p>
                        @endif
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal relative overflow-hidden snap-start shrink-0">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                      @if ($elements['image_3'])
                      @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded-sm w-full', 'placeholderClass' => 'md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded-sm w-full aspect-[4/3]'])
                      @endif
                      <div class="xl:hidden mt-12 text-center">
                      </div>
                      <div class="xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 rounded-sm bg-(--b-background) border-(--b-text)/20 shadow-md text-center">
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <span class="font-bold text-(--b-accent)">{{ $data['extra_text_4'] }}</span>
                        @endif
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h2 class="text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="max-w-xs mx-auto text-(--b-text) leading-loose">{{ $data['extra_text_6'] }}</p>
                        @endif
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hidden xl:absolute inset-y-0 right-0 -mr-8 xl:flex items-center">
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
