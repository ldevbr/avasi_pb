<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container mb-20">
    <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
  </div>
  <div class="relative">
    <div class="pb-container relative">
        <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            <div class="flex snap-start shrink-0 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 lg:flex w-full max-w-lg lg:max-w-2xl xl:max-w-4xl mb-20 md:mb-0 mr-8 md:mr-32 snap-start">
                <div class="md:shrink-0 mb-8 lg:mb-0 lg:mr-16">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block w-30 h-34 mb-6'])
                  <span class="pb-heading block">{{ $item['name'] }}</span>
                  <span class="text-sm block text-(--b-text)">{{ $item['role'] }}</span>
                </div>
                <div class="max-w-lg">
                  <p class="pb-quote mb-0">{{ $item['quote'] }}</p>
                </div>
              </div>
              @endforeach
              </div>
        </div>
      <div class="md:hidden mt-20 text-center">
      </div>
    </div>
    @if ($elements['image'])
    <div class="hidden md:block absolute top-0 right-0 h-full">
      <div class="pb-container h-full">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-52 h-full'])
      </div>
    </div>
    @endif
  </div>
</div>
