<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-sm mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4 mb-20 items-center justify-between">
        <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
          <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
        <div class="w-full md:w-1/2 px-4">
          <div class="flex items-center md:justify-end">
          </div>
        </div>
      </div>
    </div>
    <div class="overflow-hidden">
        <div class="mb-8 whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                <div class="flex flex-wrap -mx-4 mb-20">
                  <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
                    <div class="pb-card max-w-sm mx-auto lg:max-w-none bg-(--b-heading)/10 border border-(--b-background)/20 overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'w-full h-96 lg:h-full pb-media'])
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="pb-quote text-(--b-heading) mb-24">{{ $item['quote'] }}</p>
                            <div class="mt-auto">
                              <span class="pb-heading block text-(--b-heading)">{{ $item['name'] }}</span>
                              <span class="text-sm text-(--b-heading)/70">{{ $item['role'] }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4">
                    <div class="pb-card max-w-sm mx-auto lg:max-w-none bg-(--b-heading)/10 border border-(--b-background)/20 overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'w-full h-96 lg:h-full pb-media'])
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-(--b-heading) mb-24">{{ $item['text'] }}</p>
                            <div class="mt-auto">
                              <span class="block text-(--b-heading)">{{ $item['text_2'] }}</span>
                              <span class="text-sm text-(--b-heading)/70">{{ $item['text_3'] }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
    <div class="flex justify-center items-center">
    </div>
  </div>
</div>
