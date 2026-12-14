<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="max-w-4xl mx-auto">
      <h2 class="pb-title mb-16 max-w-3xl mx-auto text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="pb-card px-10 md:px-16 py-12 bg-(--b-background)">
        <div class="flex flex-wrap items-end justify-between -m-4">
          <div class="p-4 w-full md:flex-1 overflow-hidden">
            <div class="flex -m-6 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 w-full p-6 snap-start">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'mb-11 size-12'])
                <h2 class="pb-quote mb-9 text-(--b-heading)">{{ $item['quote'] }}</h2>
                <div class="flex flex-wrap -m-1.5">
                  <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'size-12'])</div>
                  <div class="w-auto p-1.5">
                    <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                    <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
                  </div>
                </div>
              </div>
              @endforeach
              </div>
          </div>
          <div class="p-4 w-full md:w-auto">
            <div class="flex flex-wrap -m-2">
              <div class="w-auto p-2">
                <span>
                  <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </div>
              <div class="w-auto p-2">
                <span>
                  <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
