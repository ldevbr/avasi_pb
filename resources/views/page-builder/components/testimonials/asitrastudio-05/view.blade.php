<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-20">
    <h1 class="font-heading text-6xl md:text-9xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
  </div>
  <div class="relative">
    <div class="relative container mx-auto px-4">
        <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            <div class="flex snap-start shrink-0">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 lg:flex w-full max-w-lg lg:max-w-2xl xl:max-w-4xl mb-20 md:mb-0 mr-8 md:mr-32">
                <div class="md:shrink-0 mb-8 lg:mb-0 lg:mr-16">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block w-30 h-34 mb-6', 'placeholderClass' => 'block w-30 h-34 mb-6 size-10 rounded-full'])
                  <span class="block">{{ $item['name'] }}</span>
                  <span class="block text-sm text-(--b-text)">{{ $item['role'] }}</span>
                </div>
                <div class="max-w-lg">
                  <p class="mb-0 text-2xl leading-snug">{{ $item['quote'] }}</p>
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
      <div class="container px-0 h-full">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-52 lg:w-auto h-full', 'placeholderClass' => 'block w-52 lg:w-auto h-full'])
      </div>
    </div>
    @endif
  </div>
</div>
