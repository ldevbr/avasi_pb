<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-10 text-center text-(--b-text)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap items-center">
      <div class="w-full md:w-1/12 px-4 mb-10 md:mb-0">
        <span class="pb-card hidden md:flex mx-auto shrink-0 items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent)">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
          </svg>
        </span>
        <div class="md:hidden flex justify-center">
          <span class="pb-card mr-6 flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent)">
            <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
            </svg>
          </span>
          <span class="pb-card flex items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent)">
            <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
            </svg>
          </span>
        </div>
      </div>
      <div class="w-full md:w-10/12 px-4 -mb-6">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['logos'] as $item)
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="flex flex-wrap">
                      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 mb-6">
                        <div class="flex mx-auto h-40 w-40 px-2 items-center justify-center rounded-full bg-(--b-background)">
                          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 mb-6">
                        <div class="flex mx-auto h-40 w-40 px-2 items-center justify-center rounded-full bg-(--b-background)">
                          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 mb-6">
                        <div class="flex mx-auto h-40 w-40 px-2 items-center justify-center rounded-full bg-(--b-background)">
                          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 mb-6">
                        <div class="flex mx-auto h-40 w-40 px-2 items-center justify-center rounded-full bg-(--b-background)">
                          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 mb-6">
                        <div class="flex mx-auto h-40 w-40 px-2 items-center justify-center rounded-full bg-(--b-background)">
                          @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 mb-6">
                        <div class="flex mx-auto h-40 w-40 px-2 items-center justify-center rounded-full bg-(--b-background)">
                          @include('page-builder.partials.image', ['image' => $item['logo_6'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
                        </div>
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
      </div>
      <div class="hidden md:block md:w-1/12 px-4">
        <span class="pb-card shrink-0 flex mx-auto items-center justify-center w-12 h-12 bg-(--b-accent)/30 hover:bg-(--b-accent)">
          <svg width="8" height="12" viewbox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
