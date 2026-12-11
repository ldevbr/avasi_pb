<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-sm mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4 mb-20 items-center justify-between">
        <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
          <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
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
                    <div class="max-w-sm mx-auto lg:max-w-none bg-(--b-heading)/10 border border-(--b-background)/20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-full h-96 lg:h-full rounded-xl object-cover object-top', 'placeholderClass' => 'w-full h-96 lg:h-full rounded-xl object-cover object-top size-10 rounded-full'])
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-(--b-background)/50 font-semibold mb-24">{{ $item['quote'] }}</p>
                            <div class="mt-auto">
                              <span class="block text-(--b-background)/50 font-semibold">{{ $item['name'] }}</span>
                              <span class="text-sm text-(--b-background)/70">{{ $item['role'] }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-(--b-heading)/10 border border-(--b-background)/20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'w-full h-96 lg:h-full rounded-xl object-cover object-top', 'placeholderClass' => 'w-full h-96 lg:h-full rounded-xl object-cover object-top size-10 rounded-full'])
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-(--b-background)/50 font-semibold mb-24">{{ $item['text'] }}</p>
                            <div class="mt-auto">
                              <span class="block text-(--b-background)/50 font-semibold">{{ $item['text_2'] }}</span>
                              <span class="text-sm text-(--b-background)/70">{{ $item['text_3'] }}</span>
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
