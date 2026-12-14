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
        <div class="mb-12 lg:mb-0 w-full lg:w-1/2 flex px-4">
          <div class="max-w-md">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="mb-6 max-w-sm">
              <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
            </div>
            @endif
            <div class="flex flex-wrap lg:-ml-5">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn lg:w-auto lg:ml-5'])
            </div>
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
