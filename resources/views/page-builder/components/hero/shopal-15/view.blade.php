<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-card relative mx-6 pt-28 pb-40 md:pb-56 border-2 border-(--b-text)/20 overflow-hidden shadow-sm">
    <div class="hidden lg:block absolute top-0 right-0 mt-44 mr-4 lg:mr-12 z-10">
      <span class="group flex items-center justify-center transform -translate-y-1 -translate-x-1 transition duration-500 h-16 w-16 rounded-full bg-(--b-heading) text-(--b-background)">
        <div class="inline-flex z-10 items-center justify-center absolute top-0 left-0 h-16 w-16 transform -translate-y-1 -translate-x-1 group-hover:-translate-y-0 group-hover:-translate-x-0 bg-(--b-accent) rounded-full transition-all duration-300">
          <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 3.91654e-07 10 8.74228e-07C4.48 1.3568e-06 -1.3568e-06 4.48 -8.74228e-07 10C-3.91654e-07 15.52 4.48 20 10 20ZM6.5 9.25L11.69 9.25L9.97 7.53C9.68 7.24 9.68 6.76 9.97 6.47C10.12 6.32 10.31 6.25 10.5 6.25C10.69 6.25 10.88 6.32 11.03 6.47L14.03 9.47C14.32 9.76 14.32 10.24 14.03 10.53L11.03 13.53C10.74 13.82 10.26 13.82 9.97 13.53C9.68 13.24 9.68 12.76 9.97 12.47L11.69 10.75L6.5 10.75C6.09 10.75 5.75 10.41 5.75 10C5.75 9.59 6.09 9.25 6.5 9.25Z" fill="white"></path>
          </svg>
        </div>
      </span>
    </div>
    <div class="pb-container relative">
      <div class="max-w-xs md:max-w-md mx-auto xl:ml-44">
        <div class="overflow-hidden">
            <h1 class="pb-display mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                @if ($elements['items'] && filled($data['items']))
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    <h1 class="text-(--b-heading) mb-7">{{ $item['text'] }}</h1>
                </div>
                @endforeach
                </div>
                @endif
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="pb-card group relative inline-block h-12 w-full sm:w-48 mb-2 bg-(--b-heading) text-(--b-background)">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
              <span class="pb-lead text-(--b-button-text)">{{ $data['subtitle'] }}</span>
            </div>
          </div>
        </div>
        @endif
        <div class="sm:hidden flex items-center justify-center mt-12">
          <span class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-(--b-accent) shadow-sm hover:shadow-md transition-all hover:bg-(--b-accent) duration-300">
            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 3.91654e-07 10 8.74228e-07C4.48 1.3568e-06 -1.3568e-06 4.48 -8.74228e-07 10C-3.91654e-07 15.52 4.48 20 10 20ZM6.5 9.25L11.69 9.25L9.97 7.53C9.68 7.24 9.68 6.76 9.97 6.47C10.12 6.32 10.31 6.25 10.5 6.25C10.69 6.25 10.88 6.32 11.03 6.47L14.03 9.47C14.32 9.76 14.32 10.24 14.03 10.53L11.03 13.53C10.74 13.82 10.26 13.82 9.97 13.53C9.68 13.24 9.68 12.76 9.97 12.47L11.69 10.75L6.5 10.75C6.09 10.75 5.75 10.41 5.75 10C5.75 9.59 6.09 9.25 6.5 9.25Z" fill="white"></path>
            </svg>
          </span>
        </div>
      </div>
    </div>
  </div>
  @if ($elements['images'] && filled($data['images']))
  <div class="pb-container -mt-24 relative">
    <div class="pb-container max-w-xs md:max-w-lg lg:max-w-3xl xl:max-w-4xl">
      <div class="flex flex-wrap sm:-mx-4 items-center">
        @foreach ($data['images'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-6 lg:mb-0">
          <span class="pb-card group relative h-56 block bg-(--b-heading) text-(--b-background)">
            <div class="pb-card h-full w-full transform -translate-y-1 -translate-x-1 group-hover:translate-y-0 group-hover:translate-x-0 border-2 border-(--b-background)/20 transition duration-300">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
            </div>
          </span>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  @endif
</div>
