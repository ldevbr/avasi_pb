<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 items-center mb-20">
      <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
        <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex items-center justify-end">
        </div>
      </div>
    </div>
    <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        <div class="flex items-center snap-start shrink-0 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
          @foreach ($data['testimonials'] as $item)
          <div class="shrink-0 mr-6 inline-block w-full max-w-lg lg:max-w-6xl snap-start">
            <div class="pb-card bg-(--b-surface) overflow-hidden">
              <div class="flex flex-wrap">
                <div class="w-full lg:w-4/12">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block h-full w-full pb-media'])
                </div>
                <div class="w-full lg:w-8/12 self-center">
                  <div class="py-16 px-8 sm:px-16 max-w-2xl">
                    <p class="pb-quote mb-8">{{ $item['quote'] }}</p>
                    <span class="pb-heading block">{{ $item['name'] }}</span>
                    <span class="text-sm block text-(--b-text)">{{ $item['role'] }}</span>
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
