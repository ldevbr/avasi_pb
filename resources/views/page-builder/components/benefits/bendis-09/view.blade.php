<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 pb-12 lg:pb-0">
        <div class="max-w-md">
          <h2 class="pb-title mb-8 text-(--b-accent)">{{ $data['title'] }}</h2>
          @foreach ($data['benefits'] as $item)
          <div class="flex items-start mb-8">
            <div class="mr-4">
              <svg class="text-(--b-accent) h-6 w-6" viewbox="0 0 26 21" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.8075 15.5254L23.3675 0.965393L26 3.59789L8.8075 20.8229L0 12.0479L2.665 9.38289L8.8075 15.5254Z"></path>
              </svg>
            </div>
            <div>
              <h3 class="pb-heading mb-2 text-(--b-accent)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
