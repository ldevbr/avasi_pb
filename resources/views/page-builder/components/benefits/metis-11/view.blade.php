<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/3 px-4 mt-12 md:mt-0 order-last md:order-first">
        <div class="flex flex-row order-last md:order-first justify-center md:justify-start">
          <div class="flex flex-col justify-center space-y-2 mr-8">
          </div>
          @if ($elements['image'])
          <div class="relative">
            <div class="absolute bg-(--b-accent)">
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover w-full h-full', 'placeholderClass' => 'object-cover w-full h-full'])
            </div>
          </div>
          @endif
        </div>
      </div>
      <div class="w-full md:w-2/3 lg:max-w-lg px-4">
        <div class="overflow-hidden">
            <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
                          @if ($elements['subtitle'] && filled($data['subtitle']))
                          <p class="leading-loose text-(--b-text)">{{ $data['subtitle'] }}</p>
                          @endif
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            @if ($elements['image_2'])
                            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-lg w-full', 'placeholderClass' => 'rounded-lg w-full aspect-[4/3]'])
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="flex items-center justify-center w-8 h-8 bg-(--b-background) rounded-full text-(--b-accent)">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </span>
                            </div>
                          </div>
                          @if ($elements['extra_text'] && filled($data['extra_text']))
                          <div class="ml-8 w-3/5">
                            <p class="text-(--b-text) leading-relaxed">{{ $data['extra_text'] }}</p>
                          </div>
                          @endif
                        </div>
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                          @endif
                          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                          <p class="leading-loose text-(--b-text)">{{ $data['extra_text_3'] }}</p>
                          @endif
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            @if ($elements['image_3'])
                            @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'rounded-lg w-full', 'placeholderClass' => 'rounded-lg w-full aspect-[4/3]'])
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="flex items-center justify-center w-8 h-8 bg-(--b-background) rounded-full text-(--b-accent)">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </span>
                            </div>
                          </div>
                          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                          <div class="ml-8 w-3/5">
                            <p class="text-(--b-text) leading-relaxed">{{ $data['extra_text_4'] }}</p>
                          </div>
                          @endif
                        </div>
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
                          @endif
                          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                          <p class="leading-loose text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                          @endif
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            @if ($elements['image_4'])
                            @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'rounded-lg w-full', 'placeholderClass' => 'rounded-lg w-full aspect-[4/3]'])
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="flex items-center justify-center w-8 h-8 bg-(--b-background) rounded-full text-(--b-accent)">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </span>
                            </div>
                          </div>
                          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                          <div class="ml-8 w-3/5">
                            <p class="text-(--b-text) leading-relaxed">{{ $data['extra_text_7'] }}</p>
                          </div>
                          @endif
                        </div>
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_8'] }}</h2>
                          @endif
                          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                          <p class="leading-loose text-(--b-text)">{{ $data['extra_text_9'] }}</p>
                          @endif
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            @if ($elements['image_5'])
                            @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'rounded-lg w-full', 'placeholderClass' => 'rounded-lg w-full aspect-[4/3]'])
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="flex items-center justify-center w-8 h-8 bg-(--b-background) rounded-full text-(--b-accent)">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </span>
                            </div>
                          </div>
                          @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                          <div class="ml-8 w-3/5">
                            <p class="text-(--b-text) leading-relaxed">{{ $data['extra_text_10'] }}</p>
                          </div>
                          @endif
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
