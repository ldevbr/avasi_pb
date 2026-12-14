<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="px-8 lg:px-24">
      <div class="pb-container mb-16 md:mb-32 text-center">
        <h1 class="pb-title relative mb-16 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="relative">
        <span class="pb-card absolute z-10 top-1/2 -left-6 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-(--b-heading) transition duration-200 text-(--b-background)">
          <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
          </svg>
        </span>
        <span class="pb-card absolute z-10 top-1/2 -right-6 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-(--b-heading) transition duration-200 text-(--b-background)">
          <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
          </svg>
        </span>
        <div class="overflow-hidden">
          <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['benefits'] as $item)
            <div class="inline-block w-full whitespace-normal snap-start shrink-0">
              <div class="flex md:flex-wrap -m-2 md:mb-16 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                <div class="shrink-0 w-full lg:w-1/2 xl:w-2/3 p-2 snap-start">
                  <div class="pb-card px-10 py-14 h-full bg-(--b-background)">
                    <h4 class="pb-heading mb-16 text-(--b-heading)">{{ $item['title'] }}</h4>
                    <div class="flex flex-wrap -m-10">
                      <div class="w-full lg:w-auto p-10">
                        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                      </div>
                      <div class="w-full lg:flex-1 p-10">
                        <h5 class="mb-6 text-(--b-heading)">{{ $item['text'] }}</h5>
                        <p class="mb-6 text-(--b-text)">{{ $item['extra_text'] }}</p>
                        <p class="mb-10 text-(--b-text)">{{ $item['extra_text_2'] }}</p>
                        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])
                      </div>
                    </div>
                  </div>
                </div>
                <div class="shrink-0 w-full lg:w-1/2 xl:w-1/3 p-2 snap-start">
                  <div class="pb-card px-10 py-14 h-full bg-(--b-background)">
                    <h4 class="mb-8 text-(--b-heading)">{{ $item['extra_text_3'] }}</h4>
                    <p class="mb-10 text-(--b-text)">{{ $item['extra_text_4'] }}</p>
                    @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'mb-8 h-64 w-full'])
                    @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary'])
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
