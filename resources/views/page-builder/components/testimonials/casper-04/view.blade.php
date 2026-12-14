<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-xl lg:max-w-none mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="relative w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
          <div class="relative max-w-md xl:max-w-xl mx-auto lg:mx-0 overflow-hidden">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-flex items-center px-3.5 h-7 mb-9 text-(--b-heading) rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<div class="mb-8 whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                <p class="pb-quote text-(--b-heading) mb-8">{{ $item['quote'] }}</p>
                <span class="pb-heading block text-(--b-heading)">{{ $item['name'] }}</span>
                <span class="text-(--b-text)">{{ $item['role'] }}</span>
              </div>
              @endforeach
              </div>
            <div>
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          <div class="relative flex items-center justify-center max-w-md xl:max-w-lg mx-auto lg:mx-0 lg:mr-0 px-16 h-112 lg:h-128 rounded-3xl overflow-hidden">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative z-10 block w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
