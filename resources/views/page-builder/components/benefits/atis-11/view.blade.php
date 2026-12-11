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
        <div class="mb-12 lg:mb-0 w-full lg:w-1/2 px-4">
          <div class="max-w-md">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="text-(--b-accent) font-bold">{{ $data['badge'] }}</span>
            @endif
            <h2 class="mb-3 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-6 max-w-sm text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
            @endif
            <ul class="text-(--b-text) font-bold">
              @foreach ($data['benefits'] as $item)
              <li class="mb-2 flex items-center">
                <svg class="mr-2 w-5 h-5 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ $item['title'] }}</span>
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
