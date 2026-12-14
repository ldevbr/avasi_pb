<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  <div class="hidden lg:block absolute bottom-0 left-0 max-w-2xs lg:max-w-sm">
    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'absolute top-0 left-0 w-64 2xl:w-80 -mt-16 ml-6 h-full aspect-[4/3] max-h-[40rem]'])
  </div>
  @endforeach
  @endif
  <div class="pb-container pt-20 lg:pt-40 relative">
    <div class="max-w-md xl:max-w-lg 2xl:max-w-xl mx-auto text-center">
        <div class="overflow-hidden">
            <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['items'] && filled($data['items']))
                <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    <h1 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h1>
                    <p class="max-w-md mx-auto mb-12">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
                @endif
        </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="sm:flex mb-24 items-center justify-center">
        @foreach ($data['items_2'] as $item)
        <div class="pb-card group relative inline-block h-12 w-full sm:w-48 mb-2 sm:mb-0 sm:mr-6 bg-(--b-heading) text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
              <span class="text-(--b-button-text)">{{ $item['text'] }}</span>
            </div>
          </div>
        </div>
        @endforeach
        </div>
      @endif
      <div class="flex items-center justify-center">
      </div>
    </div>
  </div>
  <div class="lg:hidden flex flex-wrap justify-between mt-32">
    <div class="w-full md:w-1/2 lg:w-1/3 mb-8 sm:mb-0">
      <div class="relative max-w-xs">
      </div>
    </div>
    <div class="w-full md:w-1/2 lg:w-1/3">
      <div class="relative max-w-xs ml-auto">
      </div>
    </div>
  </div>
</div>
