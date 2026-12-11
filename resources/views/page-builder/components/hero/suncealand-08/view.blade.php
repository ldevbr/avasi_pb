<div class="relative overflow-hidden overflow-x-clip">
  <div class="hidden xl:block absolute top-0 left-0 w-full lg:max-w-2xl 2xl:max-w-none 2xl:w-auto mt-28">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
    @endif
    <div class="relative pr-10">
      <span class="absolute top-1/2 left-0 -mt-18 ml-16 p-1 inline-block z-20">
        <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937445 8L7.99906 16Z" fill="currentColor"></path>
        </svg>
      </span>
      <span class="absolute top-1/2 right-0 -mt-18 mr-16 p-1 inline-block z-20">
        <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
        </svg>
      </span>
      @if ($elements['image_2'])
      <div class="absolute top-0 left-0 h-full w-full">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 pb-16 w-full max-w-xl text-center">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-5 snap-start">
                    <p class="text-xs uppercase text-(--b-background) leading-6">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
        </div>
      </div>
      @endif
    </div>
  </div>
  <div class="container px-4 mx-auto relative">
    <span class="absolute top-0 right-0 -mt-24 mr-60">
      <svg width="1" height="1152" viewbox="0 0 1 1152" fill="none" xmlns="http://www.w3.org/2000/svg"><rect opacity="0.12" x="1" width="1152" height="1.00001" transform="rotate(90 1 0)" fill="white"></rect></svg>
    </span>
    <div class="max-w-xl mx-auto xl:mr-0 pt-24 relative">
      <h1 class="text-5xl sm:text-7xl font-heading text-(--b-heading) mb-12">{{ $data['title'] }}</h1>
      @if ($elements['image_3'])
      @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'mb-22 w-full', 'placeholderClass' => 'mb-22 w-full aspect-[4/3]'])
      @endif
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <span class="group relative inline-block h-16 w-full sm:w-48 bg-(--b-heading) rounded-sm text-(--b-background)">
        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
          <div class="flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20 rounded-sm">
            <span class="text-base font-semibold text-(--b-heading) uppercase">{{ $data['subtitle'] }}</span>
          </div>
        </div>
      </span>
      @endif
      <div class="xl:hidden mt-20">
        @if ($elements['image_4'])
        @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
        @endif
        <div class="relative pr-10">
          @if ($elements['image_5'])
          <div class="absolute top-0 left-0 h-full w-full">
            @include('page-builder.partials.image', ['image' => $data['image_5'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
          <div class="absolute bottom-0 left-0 w-full pb-2 sm:pb-6 md:pb-8 text-center">
            <span class="relative z-50 p-1 mr-2 inline-block">
              <svg width="20" height="24" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937445 8L7.99906 16Z" fill="currentColor"></path>
              </svg>
            </span>
            <span class="relative z-50 p-1 inline-block">
              <svg width="20" height="24" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
              </svg>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
