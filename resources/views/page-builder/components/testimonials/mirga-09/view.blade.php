<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-12 md:mb-28 max-w-4xl mx-auto text-center">
      <h1 class="pb-title mb-11 max-w-xl md:max-w-4xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-nowrap -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
      <div class="shrink-0 w-full p-5 snap-start">
        <div class="pb-card px-10 md:px-16 pt-16 pb-20 border border-(--b-text)/20">
          <div class="mb-10 overflow-hidden">
            <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                <p class="pb-quote">{{ $item['quote'] }}</p>
              </div>
              @endforeach
              </div>
          </div>
          <div class="flex flex-wrap items-center -m-3 mb-12">
            @if ($elements['image'])
            <div class="w-auto p-3">
              <div class="w-16 h-16 overflow-hidden rounded-full">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
              </div>
            </div>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <div class="w-auto p-3">
              @foreach ($data['items'] as $item)
              <p>{{ $item['text'] }}</p>
              @endforeach
              </div>
            @endif
          </div>
          <div class="flex flex-wrap -m-1.5">
            <div class="w-auto p-1.5">
              <span class="pb-card flex items-center justify-center w-12 h-16 bg-(--b-heading) focus:ring-4 focus:ring-(--b-background)/20 transition duration-200 text-(--b-background)">
                <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
                </svg>
              </span>
            </div>
            <div class="w-auto p-1.5">
              <span class="pb-card flex items-center justify-center w-12 h-16 bg-(--b-heading) focus:ring-4 focus:ring-(--b-background)/20 transition duration-200 text-(--b-background)">
                <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
                </svg>
              </span>
            </div>
          </div>
        </div>
      </div>
      <div class="shrink-0 w-full p-5 snap-start">
        <div class="pb-card mt-56 px-16 pt-16 pb-20 border border-(--b-text)/20">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-10">{{ $data['extra_text'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-3 mb-12">
            @if ($elements['image_2'])
            <div class="w-auto p-3">
              <div class="w-16 h-16 overflow-hidden rounded-full">
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full h-full'])
              </div>
            </div>
            @endif
            @if ($elements['items_2'] && filled($data['items_2']))
            <div class="w-auto p-3">
              @foreach ($data['items_2'] as $item)
              <p>{{ $item['text'] }}</p>
              @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
