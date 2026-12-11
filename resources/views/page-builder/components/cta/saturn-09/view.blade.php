<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute bottom-0 left-0 w-2/3', 'placeholderClass' => 'absolute bottom-0 left-0 w-2/3 aspect-[4/3]'])
    @endif
    <div class="relative max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-2/3 xl:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="sm:max-w-xs sm:max-w-lg lg:max-w-xl">
            <h1 class="font-heading text-5xl sm:text-6xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="text-2xl font-semibold text-(--b-heading) mb-4">{{ $item['text'] }}</p>
            @endforeach
            @endif
            <span class="relative group inline-block py-4 px-6 text-(--b-button-text) font-semibold bg-(--b-accent) rounded-md overflow-hidden">
              <div class="relative flex items-center justify-center">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="mr-4">{{ $data['subtitle'] }}</span>
                @endif
                <span>
                  <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.83 5.28999L2.59 1.04999C2.49704 0.956266 2.38644 0.881872 2.26458 0.831103C2.14272 0.780334 2.01202 0.754196 1.88 0.754196C1.74799 0.754196 1.61729 0.780334 1.49543 0.831103C1.37357 0.881872 1.26297 0.956266 1.17 1.04999C0.983753 1.23736 0.879211 1.49081 0.879211 1.75499C0.879211 2.01918 0.983753 2.27263 1.17 2.45999L4.71 5.99999L1.17 9.53999C0.983753 9.72736 0.879211 9.98081 0.879211 10.245C0.879211 10.5092 0.983753 10.7626 1.17 10.95C1.26344 11.0427 1.37426 11.116 1.4961 11.1658C1.61794 11.2155 1.7484 11.2408 1.88 11.24C2.01161 11.2408 2.14207 11.2155 2.26391 11.1658C2.38575 11.116 2.49656 11.0427 2.59 10.95L6.83 6.70999C6.92373 6.61703 6.99813 6.50643 7.04889 6.38457C7.09966 6.26271 7.1258 6.13201 7.1258 5.99999C7.1258 5.86798 7.09966 5.73728 7.04889 5.61542C6.99813 5.49356 6.92373 5.38296 6.83 5.28999Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
            </span>
          </div>
        </div>
        @if ($elements['image_2'])
        <div class="w-full lg:w-1/3 xl:w-1/2 px-4">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full max-w-sm ml-auto', 'placeholderClass' => 'w-full max-w-sm ml-auto aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
