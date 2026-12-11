<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 items-center mb-20">
      <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
        <h1 class="font-heading text-6xl md:text-9xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex items-center justify-end">
        </div>
      </div>
    </div>
    <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        <div class="flex items-center flex-xl-nowrap snap-start shrink-0">
          @foreach ($data['testimonials'] as $item)
          <div class="shrink-0 mr-6 inline-block w-full max-w-lg lg:max-w-6xl">
            <div class="bg-(--b-surface) rounded-4xl overflow-hidden">
              <div class="flex flex-wrap">
                <div class="w-full lg:w-4/12">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block h-full w-full rounded-4xl object-cover', 'placeholderClass' => 'block h-full w-full rounded-4xl object-cover size-10 rounded-full'])
                </div>
                <div class="w-full lg:w-8/12 self-center">
                  <div class="py-16 px-8 sm:px-16 max-w-2xl">
                    <p class="mb-8 text-2xl leading-snug">{{ $item['quote'] }}</p>
                    <span class="block">{{ $item['name'] }}</span>
                    <span class="block text-sm text-(--b-text)">{{ $item['role'] }}</span>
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
