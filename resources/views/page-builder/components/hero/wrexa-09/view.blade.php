<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mx-auto">
      <div class="flex flex-wrap justify-center items-center -mx-4 mb-14">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="w-full px-4 mb-10 text-center">
          <span class="text-lg">{{ $data['badge'] }}</span>
        </div>
        @endif
        <div class="hidden lg:block w-auto px-4">
          <span class="inline-block">
            <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 18L1 10L9 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        <div class="w-full lg:w-2/3 px-4 text-center">
            <div class="overflow-hidden">
                <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full snap-start">
                        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl text-(--b-heading)">{{ $data['title'] }}</h1>
                    </div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <div class="shrink-0 w-full snap-start">
                        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl text-(--b-heading)">{{ $data['subtitle'] }}</h1>
                    </div>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <div class="shrink-0 w-full snap-start">
                        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl text-(--b-heading)">{{ $data['extra_text'] }}</h1>
                    </div>
                    @endif
                </div>
            </div>
          <div class="lg:hidden mt-16">
            <span class="inline-block mr-4">
              <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 18L1 10L9 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </span>
            <span class="inline-block">
              <svg width="12" height="20" viewbox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 2L11 10L2 18" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </span>
          </div>
        </div>
        <div class="hidden lg:block w-auto px-4">
          <span class="inline-block">
            <svg width="12" height="20" viewbox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 2L11 10L2 18" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        <div class="w-full mt-16 px-4 text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-8 sm:px-16 py-4 text-center font-medium'])</div>
      </div>
      <div class="max-w-max mx-auto mb-14">
        <div class="h-14 w-px bg-(--b-heading) text-(--b-background)"></div>
        <div class="h-26 w-px bg-(--b-background)"></div>
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full mx-auto', 'placeholderClass' => 'block w-full mx-auto aspect-[4/3]'])
      @endif
    </div>
  </div>
</div>
