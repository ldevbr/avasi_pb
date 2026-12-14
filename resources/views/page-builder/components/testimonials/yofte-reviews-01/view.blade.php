<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="pb-container relative">
    <h2 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        @foreach ($data['testimonials'] as $item)
        <div class="shrink-0 w-full p-5 snap-start">
            <div class="relative max-w-4xl mx-auto">
              <div class="relative mx-auto mb-20 py-12 md:py-28 bg-(--b-heading)/10 border border-(--b-text)/20">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-32 h-32 mb-10 mx-auto rounded-full'])
                <div class="relative max-w-2xl px-4 mx-auto">
                  <div class="max-w-md mx-auto px-4">
                    <h3 class="pb-quote mb-16 text-(--b-heading)">{{ $item['quote'] }}</h3>
                    <div class="flex flex-wrap items-center">
                      <p class="pb-heading mb-6 md:mb-0 text-(--b-heading)">{{ $item['name'] }}</p>
                      <div class="ml-auto flex items-center justify-end">
                        <span class="pb-card mr-5 flex items-center justify-center w-12 h-12 bg-(--b-heading)/10 hover:bg-(--b-heading)/10">
                          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
                          </svg>
                        </span>
                        <span class="pb-card flex items-center justify-center w-12 h-12 bg-(--b-heading)/10 hover:bg-(--b-heading)/10">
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
        </div>
        @endforeach
        </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
  </div>
</div>
