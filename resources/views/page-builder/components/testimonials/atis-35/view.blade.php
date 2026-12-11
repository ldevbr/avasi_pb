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
  <div class="py-20 bg-(--b-surface) radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="max-w-6xl mx-auto">
        <div class="overflow-hidden">
            <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-(--b-background) rounded-lg shadow-sm">
                      @if ($elements['image'])
                      <div class="w-full lg:w-1/3">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover', 'placeholderClass' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover aspect-[4/3]'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          @if ($elements['extra_text'] && filled($data['extra_text']))
                          <p class="mb-8 text-2xl text-(--b-text)">{{ $data['extra_text'] }}</p>
                          @endif
                          <div class="flex items-center justify-between">
                            <div>
                              <h4 class="text-2xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h4>
                              @if ($elements['subtitle'] && filled($data['subtitle']))
                              <p class="text-(--b-accent)">{{ $data['subtitle'] }}</p>
                              @endif
                            </div>
                            @if ($elements['image_2'])
                            <span>
                              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                            </span>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-(--b-background) rounded-lg shadow-sm">
                      @if ($elements['image_3'])
                      <div class="w-full lg:w-1/3">
                        @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover', 'placeholderClass' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover aspect-[4/3]'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                          <p class="mb-8 text-2xl text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                          @endif
                          <div class="flex items-center justify-between">
                            <div>
                              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                              <h4 class="text-2xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                              @endif
                              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                              <p class="text-(--b-accent)">{{ $data['extra_text_4'] }}</p>
                              @endif
                            </div>
                            @if ($elements['image_4'])
                            <span>
                              @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                            </span>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-(--b-background) rounded-lg shadow-sm">
                      @if ($elements['image_5'])
                      <div class="w-full lg:w-1/3">
                        @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover', 'placeholderClass' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover aspect-[4/3]'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                          <p class="mb-8 text-2xl text-(--b-text)">{{ $data['extra_text_5'] }}</p>
                          @endif
                          <div class="flex items-center justify-between">
                            <div>
                              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                              <h4 class="text-2xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_6'] }}</h4>
                              @endif
                              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                              <p class="text-(--b-accent)">{{ $data['extra_text_7'] }}</p>
                              @endif
                            </div>
                            @if ($elements['image_6'])
                            <span>
                              @include('page-builder.partials.image', ['image' => $data['image_6'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                            </span>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-(--b-background) rounded-lg shadow-sm">
                      @if ($elements['image_7'])
                      <div class="w-full lg:w-1/3">
                        @include('page-builder.partials.image', ['image' => $data['image_7'], 'class' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover', 'placeholderClass' => 'mb-5 lg:mb-0 w-full rounded-lg object-cover aspect-[4/3]'])
                      </div>
                      @endif
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                          <p class="mb-8 text-2xl text-(--b-text)">{{ $data['extra_text_8'] }}</p>
                          @endif
                          <div class="flex items-center justify-between">
                            <div>
                              @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                              <h4 class="text-2xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_9'] }}</h4>
                              @endif
                              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                              <p class="text-(--b-accent)">{{ $data['extra_text_10'] }}</p>
                              @endif
                            </div>
                            @if ($elements['image_8'])
                            <span>
                              @include('page-builder.partials.image', ['image' => $data['image_8'], 'class' => 'h-6', 'placeholderClass' => 'h-6 w-full'])
                            </span>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-md mx-auto text-center">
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
