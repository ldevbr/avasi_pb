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
            <h2 class="pb-title mb-3 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-6 max-w-sm text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
            <ul class="text-(--b-text) font-bold">
              @foreach ($data['benefits'] as $item)
              <li class="mb-2 flex items-center">
                <svg class="mr-2 w-5 h-5 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="pb-heading">{{ $item['title'] }}</span>
              </li>
              @endforeach
              </ul>
          </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/2">
          @foreach ($data['images'] as $item)
          <div class="mb-4 flex flex-wrap items-end">
            <div class="mb-4 lg:mb-0 w-full lg:w-2/3 px-3">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full h-32 lg:h-48 pb-media'])
            </div>
            <div class="w-full lg:w-1/3 px-3">
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'w-full h-32 pb-media'])
            </div>
          </div>
          @endforeach
          </div>
        @endif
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
