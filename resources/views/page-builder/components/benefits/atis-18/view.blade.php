<div class="overflow-x-clip">
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-background)">
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="mb-12 lg:mb-0 w-full lg:w-1/2 px-4">
          <div class="max-w-md">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
            <ul>
              @foreach ($data['benefits'] as $item)
              <li class="flex mb-4">
                <div>
                  <svg class="mr-3 w-8 h-8 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                  </svg>
                </div>
                <div class="max-w-xs">
                  <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
                  <p class="text-(--b-text)">{{ $item['text'] }}</p>
                </div>
              </li>
              @endforeach
              </ul>
          </div>
        </div>
        <div class="flex flex-wrap items-center w-full lg:w-1/2 px-4">
          @if ($elements['images'] && filled($data['images']))
          <div class="mb-6 w-full lg:w-1/2 px-3">
            @foreach ($data['images'] as $item)
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-6 w-full h-64 pb-media'])
            @endforeach
            </div>
          @endif
          @if ($elements['image'])
          <div class="w-full lg:w-1/2 px-3">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-64 pb-media'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-heading)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</div>
