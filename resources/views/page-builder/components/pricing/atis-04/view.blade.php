<sectionx-data="{ pricing:="" 'monthly'="" }"="" class="overflow-x-clip">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-accent) radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="mb-16 max-w-lg mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-(--b-button-text) font-bold">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading text-(--b-button-text)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-6 text-(--b-button-text)">{{ $data['subtitle'] }}</p>
        @endif
        <div class="inline-block py-1 px-1 bg-(--b-accent) rounded-lg">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mr-1 text-sm py-2 px-4 shadow-md font-bold'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-sm py-2 px-4 text-(--b-accent) hover:text-(--b-accent) font-bold'])
          @endif
        </div>
      </div>
      <div class="flex flex-wrap max-w-4xl mx-auto">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="py-8 px-10 max-w-md mx-auto bg-(--b-heading) shadow-sm rounded-sm text-center text-(--b-background)">
            <div class="mb-12">
              <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="mb-6 text-(--b-background)">{{ $item['text'] }}</p>
            </div>
            <div>
              <span class="text-5xl lg:text-6xl font-bold">{{ $item['price'] }}</span>
              <span class="hidden text-5xl lg:text-6xl font-bold">{{ $item['extra_text'] }}</span>
              <span class="text-(--b-background)">{{ $item['period'] }}</span>
              <span class="hidden text-(--b-background)">{{ $item['extra_text_2'] }}</span>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block mt-6 w-full py-2 px-6 font-bold leading-loose'])
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</sectionx-data="{>
