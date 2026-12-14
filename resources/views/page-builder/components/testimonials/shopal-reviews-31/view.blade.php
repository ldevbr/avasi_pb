<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="hidden lg:block w-auto px-4">
        </div>
        <div class="w-full lg:w-2/3 px-4">
          <div class="max-w-3xl mx-auto">
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['testimonials'] as $item)
                    <div class="shrink-0 w-full p-3 snap-start">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-16 h-16 mb-6 rounded-full border-2 border-(--b-text)/20 shadow-sm'])
                              <h5 class="pb-heading mb-1 text-(--b-heading)">{{ $item['name'] }}</h5>
                              <span class="text-(--b-heading)">{{ $item['role'] }}</span>
                            </div>
                          </div>
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="pb-quote text-(--b-heading)">{{ $item['quote'] }}</p>
                            </div>
                          </div>
                        </div>
                    </div>
                    @endforeach
                    </div>
            </div>
          </div>
        </div>
        <div class="lg:hidden w-full px-4 mt-16">
          <div class="flex items-center justify-center">
          </div>
        </div>
        <div class="hidden lg:block w-auto px-4">
        </div>
      </div>
    </div>
  </div>
</div>
