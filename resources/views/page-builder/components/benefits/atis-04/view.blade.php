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
      <div class="flex flex-wrap items-center -mx-4">
        <div class="mb-12 lg:mb-0 w-full lg:w-1/2 flex px-4">
          <div class="max-w-md">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="text-(--b-accent) font-bold">{{ $data['badge'] }}</span>
            @endif
            <h2 class="mb-6 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="mb-6 max-w-sm">
              <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
            </div>
            @endif
            <div class="flex flex-wrap lg:-ml-5">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-button lg:w-auto py-2 px-6 leading-loose lg:ml-5 font-bold'])
            </div>
          </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/2">
          @foreach ($data['images'] as $item)
          <div class="mb-4 flex flex-wrap items-end">
            <div class="mb-4 lg:mb-0 w-full lg:w-2/3 px-3">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full h-32 lg:h-48 object-cover rounded-sm', 'placeholderClass' => 'w-full h-32 lg:h-48 object-cover rounded-sm'])
            </div>
            <div class="w-full lg:w-1/3 px-3">
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'w-full h-32 object-cover rounded-sm', 'placeholderClass' => 'w-full h-32 object-cover rounded-sm'])
            </div>
          </div>
          @endforeach
          </div>
        @endif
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
