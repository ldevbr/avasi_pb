<div class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-background) radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="mb-16 max-w-md mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-(--b-accent) font-bold">{{ $data['badge'] }}</span>
        @endif
        <h2 class="text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['benefits'] as $item)
        <div class="mb-8 lg:mb-0 w-full lg:w-1/3 px-4">
          <div class="py-12 px-6 bg-(--b-surface) rounded-sm shadow-md text-center">
            <span class="mb-6 inline-block p-2 rounded-lg bg-(--b-accent)">
              <svg class="w-10 h-10 text-(--b-button-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </span>
            <h3 class="px-8 mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-background)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
