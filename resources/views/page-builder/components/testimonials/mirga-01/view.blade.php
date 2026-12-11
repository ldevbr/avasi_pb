<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="p-12 max-w-2xl ml-auto rounded-4xl">
      <h6 class="mb-10 text-5xl font-medium tracking-tight font-heading text-(--b-heading)">{{ $data['title'] }}</h6>
      <div class="mb-10">
        <div class="py-16 border border-(--b-text)/20 overflow-hidden rounded-4xl">
          <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="px-10 inline-block w-full whitespace-normal snap-start shrink-0">
              <p class="text-2xl text-(--b-text) text-center font-semibold max-w-sm mx-auto">{{ $item['quote'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      <div class="flex flex-wrap justify-between -m-4">
        <div class="w-auto p-4">
          <div class="flex flex-wrap items-center -m-3">
            @if ($elements['image'])
            <div class="w-auto p-3">
              <div class="w-16 h-16 overflow-hidden rounded-full">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
              </div>
            </div>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <div class="w-auto p-3">
              @foreach ($data['items'] as $item)
              <p class="text-2xl font-semibold tracking-tight">{{ $item['text'] }}</p>
              @endforeach
              </div>
            @endif
          </div>
        </div>
        <div class="w-auto p-4">
          <div class="flex flex-wrap -m-0.5">
            <div class="w-auto p-0.5">
              <span class="flex items-center justify-center w-12 h-16 bg-(--b-surface) rounded-lg focus:ring-4 focus:ring-(--b-text)/20 transition duration-200">
                <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
                </svg>
              </span>
            </div>
            <div class="w-auto p-0.5">
              <span class="flex items-center justify-center w-12 h-16 bg-(--b-heading) rounded-lg focus:ring-4 focus:ring-(--b-background)/20 transition duration-200 text-(--b-background)">
                <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
                </svg>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
