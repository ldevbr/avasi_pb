<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="overflow-hidden">
      <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        @foreach ($data['testimonials'] as $item)
        <div class="shrink-0 w-full snap-start">
          <div class="relative flex mb-20 flex-wrap bg-(--b-background)">
            <div class="relative w-full md:w-1/2 lg:w-1/3 h-64 md:h-auto">
              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'h-full w-full'])
            </div>
            <div class="w-full md:w-1/2 lg:w-2/3 p-6 self-center">
              <div class="max-w-lg mx-auto">
                <div class="mb-10 pb-10 border-b">
                  <h2 class="pb-heading mb-2 text-(--b-heading)">{{ $item['name'] }}</h2>
                  <span class="text-(--b-accent)">{{ $item['role'] }}</span>
                </div>
                <div class="mb-10">
                  <span>
                  </span>
                  <span>
                  </span>
                  <span>
                  </span>
                  <span>
                  </span>
                  <span>
                  </span>
                </div>
                <p class="pb-quote mb-12 md:mb-20 text-(--b-text)">{{ $item['quote'] }}</p>
                <div class="flex flex-wrap items-center">
                  <p class="text-(--b-heading)">{{ $item['text'] }}</p>
                  <div class="ml-auto flex items-center justify-end">
                    <span class="pb-card mr-4 flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent)">
                      <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
                      </svg>
                    </span>
                    <span class="pb-card flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent)">
                      <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
                      </svg>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
    <div class="text-center">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
  </div>
</div>
