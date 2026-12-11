<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 lg:px-24">
      <div class="mb-16 md:mb-32 max-w-5xl mx-auto text-center">
        <h1 class="relative mb-16 text-6xl sm:text-9xl xl:text-9xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl text-(--b-text) font-medium tracking-tight">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="relative">
        <span class="absolute z-10 top-1/2 -left-6 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-(--b-heading) rounded-lg transition duration-200 text-(--b-background)">
          <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
          </svg>
        </span>
        <span class="absolute z-10 top-1/2 -right-6 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-(--b-heading) rounded-lg transition duration-200 text-(--b-background)">
          <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
          </svg>
        </span>
        <div class="overflow-hidden">
          <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['benefits'] as $item)
            <div class="inline-block w-full whitespace-normal snap-start shrink-0">
              <div class="flex md:flex-wrap -m-2 md:mb-16">
                <div class="shrink-0 w-full lg:w-1/2 xl:w-2/3 p-2">
                  <div class="px-10 py-14 h-full bg-(--b-background) rounded-4xl">
                    <h4 class="mb-16 text-4xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $item['title'] }}</h4>
                    <div class="flex flex-wrap -m-10">
                      <div class="w-full lg:w-auto p-10">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'object-cover w-full', 'placeholderClass' => 'object-cover w-full aspect-[4/3]'])
                      </div>
                      <div class="w-full lg:flex-1 p-10">
                        <h5 class="mb-6 text-2xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $item['text'] }}</h5>
                        <p class="mb-6 text-xl text-(--b-text) font-medium">{{ $item['extra_text'] }}</p>
                        <p class="mb-10 text-xl text-(--b-text) font-medium">{{ $item['extra_text_2'] }}</p>
                        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl border'])
                      </div>
                    </div>
                  </div>
                </div>
                <div class="shrink-0 w-full lg:w-1/2 xl:w-1/3 p-2">
                  <div class="px-10 py-14 h-full bg-(--b-background) rounded-4xl">
                    <h4 class="mb-8 text-4xl font-semibold tracking-tight font-heading text-(--b-heading)">{{ $item['extra_text_3'] }}</h4>
                    <p class="mb-10 text-xl text-(--b-text) font-medium">{{ $item['extra_text_4'] }}</p>
                    @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'mb-8 object-cover h-64', 'placeholderClass' => 'mb-8 object-cover h-64 w-full'])
                    @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl border'])
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        <div class="flex flex-wrap justify-center -m-2">
          <div class="w-auto p-2"><span class="inline-block w-2 h-2 bg-(--b-surface) rounded-full"></span></div>
          <div class="w-auto p-2"><span class="inline-block w-2 h-2 bg-(--b-surface) rounded-full"></span></div>
        </div>
      </div>
    </div>
  </div>
</div>
