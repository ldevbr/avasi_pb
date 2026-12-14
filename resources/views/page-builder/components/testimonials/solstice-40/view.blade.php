<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <div class="max-w-xs">
          <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="flex flex-wrap gap-6 mb-16">
          <span class="rounded-full border border-(--b-text)/20 bg-(--b-heading) hover:bg-(--b-heading) p-3 focus:ring-3 focus:ring-(--b-accent)/30 transition duration-200 shadow-sm text-(--b-background)">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
              <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="rounded-full border border-(--b-text)/20 bg-(--b-heading) hover:bg-(--b-heading) p-3 focus:ring-3 focus:ring-(--b-accent)/30 transition duration-200 shadow-sm text-(--b-background)">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
              <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
      <div class="w-full lg:w-2/3 p-4 relative h-96">
        <div class="lg:absolute lg:top-0 lg:transform lg:-right-3/4">
          <div class="hidden lg:block relative mb-16 w-80 lg:w-128 mx-auto lg:mx-0">
          </div>
          <div class="overflow-hidden">
            <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 w-full max-w-sm px-4 snap-start">
                <div class="pb-card flex flex-col justify-between h-full border border-(--b-text)/20 bg-(--b-heading) p-8 text-(--b-background)">
                  <h2 class="pb-quote mb-20 text-(--b-background)">{{ $item['quote'] }}</h2>
                  <div class="flex items-center gap-4 flex-wrap">
                    <div class="rounded-full bg-(--b-heading)/10 overflow-hidden">
                      @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
                    </div>
                    <div>
                      <h2 class="pb-heading mb-1 text-(--b-background)">{{ $item['name'] }}</h2>
                      <p class="text-sm text-(--b-background)">{{ $item['role'] }}</p>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
