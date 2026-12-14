<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 my-auto">
        <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                @if ($elements['items'] && filled($data['items']))
                <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-5 snap-start">
                    <p class="pb-heading mb-3">{{ $item['title'] }}</p>
                    <p class="mb-12 text-(--b-text)">{{ $item['text'] }}</p>
                    <h2 class="mb-12 text-(--b-heading)">{{ $item['extra_text'] }}</h2>
                </div>
                @endforeach
                </div>
                @endif
        </div>
        <div class="flex items-center">
          <span class="hidden lg:block w-14 h-14 mr-4 rounded-full border hover:bg-(--b-surface)">
            <svg class="mx-auto" width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.30024 6.25122L18.2502 6.25122" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30029 1.25024L1.36329 6.25124L9.30029 11.2522L9.30029 1.25024Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="hidden lg:block w-14 h-14 rounded-full border hover:bg-(--b-surface)">
            <svg class="mx-auto" width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.69976 6.74878L0.749756 6.74878" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69971 11.7498L17.6367 6.74876L9.69971 1.74776V11.7498Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
      <div class="relative w-full lg:w-1/2 px-4 flex flex-wrap items-center justify-center mb-6 lg:mb-0">
        <div class="lg:hidden mb-12">
          <span class="w-14 h-14 mr-6 rounded-full border hover:bg-(--b-surface)">
            <svg class="mx-auto" width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M19 12L5 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M12 19L5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="w-14 h-14 rounded-full border hover:bg-(--b-surface)">
            <svg class="mx-auto" width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M5 12L19 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M12 5L19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        @if ($elements['images'] && filled($data['images']))
        @foreach ($data['images'] as $item)
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'relative w-full mx-auto aspect-[4/3] max-h-[40rem]'])
        @endforeach
        @endif
        </div>
    </div>
  </div>
</div>
