<div class="overflow-x-clip">
  <div class="relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="hidden lg:block absolute top-0 left-0 h-full w-full max-w-md 2xl:max-w-3xl object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block lg:hidden mb-24 w-full object-cover', 'placeholderClass' => 'block lg:hidden mb-24 w-full object-cover aspect-[4/3]'])
    @endif
    <div class="container mx-auto px-4 lg:pt-60 pb-32 relative">
      <div class="max-w-6xl ml-auto">
        <div class="flex flex-wrap -mx-4">
          @if ($elements['image_2'])
          <div class="w-full md:w-1/3 mb-16 md:mb-0 -mt-64 lg:-mt-0 p-0">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block w-full mx-auto max-w-xs', 'placeholderClass' => 'block w-full mx-auto max-w-xs aspect-[4/3]'])
          </div>
          @endif
          <div class="w-full md:w-2/3 px-4">
            <div class="max-w-md sm:max-w-lg xl:max-w-2xl mx-auto md:pl-10">
              <h1 class="font-heading text-5xl sm:text-6xl xl:text-8xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="max-w-lg text-2xl font-light text-(--b-heading) mb-16">{{ $data['subtitle'] }}</p>
              @endif
              <span class="relative group inline-block h-14 px-8 py-4 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden">
                <div class="relative flex items-center justify-center">
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <span class="mr-3">{{ $data['extra_text'] }}</span>
                  @endif
                  <svg width="11" height="12" viewbox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.95669 1.7573L9.55635 1.7573M9.55635 1.7573L9.55635 8.35696M9.55635 1.7573L1.07107 10.2426" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
