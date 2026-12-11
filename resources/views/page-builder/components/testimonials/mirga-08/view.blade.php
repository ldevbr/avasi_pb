<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-12 md:mb-28 max-w-3xl">
      <h1 class="mb-10 text-6xl sm:text-9xl xl:text-9xl text-(--b-heading) font-semibold font-heading max-w-xs sm:max-w-sm md:max-w-xl xl:max-w-3xl">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-2xl text-(--b-text) font-semibold tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/3 p-3">
        <div class="overflow-hidden rounded-4xl">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="py-4 px-10 bg-(--b-surface) border-b border-(--b-text)/20">
            <p class="text-2xl text-(--b-heading) font-semibold tracking-tight">{{ $data['extra_text'] }}</p>
          </div>
          @endif
          <div class="p-10 bg-(--b-surface)">
            @if ($elements['image'])
            <div class="mb-4 w-32 h-32 overflow-hidden rounded-full">
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
            </div>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-2 text-3xl text-(--b-heading) font-semibold tracking-tight">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-lg bg-transparent border'])
          </div>
        </div>
      </div>
      <div class="w-full md:w-2/3 p-3">
        <div class="flex flex-wrap -m-2.5">
          <div class="w-full p-2.5">
            <div class="px-10 md:px-16 pt-16 pb-20 border border-(--b-text)/20 rounded-2xl">
              <div class="mb-20 overflow-hidden">
                <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                  @foreach ($data['testimonials'] as $item)
                  <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <p class="text-4xl md:text-5xl xl:text-7xl text-(--b-heading) font-semibold tracking-tight max-w-5xl">{{ $item['quote'] }}</p>
                  </div>
                  @endforeach
                  </div>
              </div>
              <div class="flex flex-wrap -m-1.5">
                <div class="w-auto p-1.5">
                  <span class="flex items-center justify-center w-12 h-16 bg-(--b-surface) rounded-lg focus:ring-4 focus:ring-(--b-text)/20 transition duration-200">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
                    </svg>
                  </span>
                </div>
                <div class="w-auto p-1.5">
                  <span class="flex items-center justify-center w-12 h-16 bg-(--b-surface) rounded-lg focus:ring-4 focus:ring-(--b-text)/20 transition duration-200">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
                    </svg>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        <div class="relative">
          <div class="absolute top-5 w-full">
            <div class="flex flex-wrap -m-2.5">
              @foreach ($data['items_2'] as $item)
              <div class="w-full p-2.5">
                <div class="px-16 pt-16 pb-20 border border-(--b-text)/20 rounded-2xl">
                  <p class="text-4xl md:text-5xl xl:text-7xl text-(--b-heading) font-semibold tracking-tight max-w-5xl">{{ $item['text'] }}</p>
                </div>
              </div>
              @endforeach
              </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
