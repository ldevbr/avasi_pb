<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full pb-media aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:max-w-sm lg:ml-auto">
          <h2 class="pb-title mb-12 mt-3 text-(--b-heading)">{{ $data['title'] }}</h2>
          @foreach ($data['benefits'] as $item)
          <div class="flex mb-6">
            <div class="mr-5 text-(--b-text)">
              <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="max-w-sm">
              <h3 class="pb-heading mb-2 -mt-1 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
