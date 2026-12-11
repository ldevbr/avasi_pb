<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 pt-16 bg-(--b-background) border border-(--b-text)/20 rounded-t-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap items-center justify-between -m-4 pb-12">
          <div class="w-full md:w-1/2 p-4">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-2 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
            @endif
            <h2 class="font-heading text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
          </div>
          <div class="w-full md:w-1/2 p-4">
            <div class="flex flex-wrap md:justify-end -m-2">
              <div class="w-auto p-2">
                <span class="inline-block px-10 py-3.5 text-(--b-background) hover:text-(--b-accent) bg-(--b-surface) hover:bg-(--b-surface) rounded-full">
                  <svg width="8" height="14" viewbox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.98023 0.319993L2.77023 3.52999L0.800234 5.48999C-0.0297656 6.31999 -0.0297656 7.66999 0.800234 8.49999L5.98023 13.68C6.66023 14.36 7.82023 13.87 7.82023 12.92V7.30999V1.07999C7.82023 0.119992 6.66023 -0.360007 5.98023 0.319993Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
              <div class="w-auto p-2">
                <span class="inline-block px-10 py-3.5 text-(--b-accent) bg-(--b-surface) rounded-full">
                  <svg width="8" height="14" viewbox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.01977 0.319993L5.22977 3.52999L7.19977 5.48999C8.02977 6.31999 8.02977 7.66999 7.19977 8.49999L2.01977 13.68C1.33977 14.36 0.179766 13.87 0.179766 12.92V7.30999V1.07999C0.179766 0.119992 1.33977 -0.360007 2.01977 0.319993Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="relative px-8">
      <div class="max-w-7xl mx-auto">
          <div class="relative z-10 flex flex-nowrap -m-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['testimonials'] as $item)
            <div class="shrink-0 max-w-sm w-full p-4 snap-start">
              <div class="flex flex-col justify-between p-8 h-full bg-(--b-surface) border border-(--b-text)/20 rounded-3xl shadow-md">
                <div class="flex-initial mb-14">
                  <svg class="mb-4" width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.787 15.5068H4.53366C4.64033 9.28012 5.86699 8.25346 9.69366 5.98679C10.1337 5.72012 10.2803 5.16012 10.0137 4.70679C9.76033 4.26679 9.18699 4.12012 8.74699 4.38679C4.24033 7.05346 2.66699 8.68012 2.66699 16.4268V23.6135C2.66699 25.8935 4.52033 27.7335 6.78699 27.7335H10.787C13.1337 27.7335 14.907 25.9601 14.907 23.6135V19.6135C14.907 17.2801 13.1337 15.5068 10.787 15.5068Z" fill="currentColor"></path>
                    <path d="M25.2134 15.5065H18.9601C19.0667 9.27988 20.2934 8.25321 24.1201 5.98655C24.5601 5.71988 24.7067 5.15988 24.4401 4.70655C24.1734 4.26655 23.6134 4.11988 23.1601 4.38655C18.6534 7.05321 17.0801 8.67988 17.0801 16.4399V23.6265C17.0801 25.9065 18.9334 27.7465 21.2001 27.7465H25.2001C27.5467 27.7465 29.3201 25.9732 29.3201 23.6265V19.6265C29.3334 17.2799 27.5601 15.5065 25.2134 15.5065Z" fill="currentColor"></path>
                  </svg>
                  <p class="text-lg text-(--b-text) font-bold">{{ $item['quote'] }}</p>
                </div>
                <div class="flex-initial">
                  <div class="flex flex-wrap -m-2">
                    <div class="w-auto p-2">
                      @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'rounded-full', 'placeholderClass' => 'rounded-full size-10'])
                    </div>
                    <div class="flex-1 p-2">
                      <h3 class="font-heading text-lg text-(--b-heading) font-black">{{ $item['name'] }}</h3>
                      <p class="text-sm text-(--b-text) font-bold">{{ $item['role'] }}</p>
                    </div>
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
