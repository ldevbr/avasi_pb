<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <h2 class="mb-16 max-w-3xl mx-auto font-heading font-semibold text-center text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="px-10 md:px-16 py-12 bg-(--b-background) rounded-10">
        <div class="flex flex-wrap items-end justify-between -m-4">
          <div class="p-4 w-full md:flex-1 overflow-hidden">
            <div class="flex -m-6 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              @foreach ($data['testimonials'] as $item)
              <div class="shrink-0 w-full p-6 snap-start">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-11', 'placeholderClass' => 'mb-11 size-10 rounded-full'])
                <h2 class="mb-9 font-heading font-medium text-2xl text-(--b-heading)">{{ $item['quote'] }}</h2>
                <div class="flex flex-wrap -m-1.5">
                  <div class="w-auto p-1.5">@include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])</div>
                  <div class="w-auto p-1.5">
                    <h3 class="font-heading font-semibold text-(--b-heading) text-lg">{{ $item['name'] }}</h3>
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
