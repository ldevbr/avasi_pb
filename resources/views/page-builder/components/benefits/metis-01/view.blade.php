<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:flex-nowrap">
      @if ($elements['image'])
      <div class="relative w-full lg:w-1/2 order-1 lg:order-0 my-12 lg:my-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative mx-auto w-full z-10 pb-media aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 lg:order-1">
        <div class="py-6 lg:pl-32">
          <div class="mb-4">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow pb-card py-1 px-3 text-(--b-accent) bg-(--b-accent)/10">{{ $data['badge'] }}</span>
            @endif
            <h2 class="pb-title mt-3 text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
          @foreach ($data['benefits'] as $item)
          <div class="flex items-start py-4">
            <div class="w-8 mr-5 text-(--b-accent)">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <div>
              <h3 class="pb-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
