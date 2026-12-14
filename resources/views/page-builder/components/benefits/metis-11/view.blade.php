<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/3 px-4 mt-12 md:mt-0 order-last md:order-first">
        <div class="flex flex-row order-last md:order-first justify-center md:justify-start">
          <div class="flex flex-col justify-center space-y-2 mr-8">
          </div>
          @if ($elements['image'])
          <div class="relative">
            <div class="absolute bg-(--b-accent)">
              @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
            </div>
          </div>
          @endif
        </div>
      </div>
      <div class="w-full md:w-2/3 lg:max-w-lg px-4">
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['benefits'] as $item)
                <div class="shrink-0 w-full p-10 snap-start">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          <h2 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h2>
                          <p class="text-(--b-text)">{{ $item['text'] }}</p>
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'pb-media w-full aspect-[4/3] max-h-[40rem]'])
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="flex items-center justify-center w-8 h-8 bg-(--b-background) rounded-full text-(--b-accent)">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </span>
                            </div>
                          </div>
                          <div class="ml-8 w-3/5">
                            <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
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
  </div>
</div>
