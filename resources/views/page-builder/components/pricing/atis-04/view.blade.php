<sectionx-data="{ pricing:="" 'monthly'="" }"="" class="overflow-x-clip">
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-(--b-heading)/10">
    <div class="pb-container">
      <div class="mb-16 max-w-lg mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mb-2 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-6 text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        <div class="pb-card inline-block py-1 px-1 bg-(--b-heading)/10">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mr-1 shadow-md'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link py-2 px-4'])
          @endif
        </div>
      </div>
      <div class="flex flex-wrap max-w-4xl mx-auto">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="pb-card py-8 px-10 max-w-md mx-auto bg-(--b-heading) shadow-sm text-center text-(--b-background)">
            <div class="mb-12">
              <h3 class="pb-heading mb-4 text-(--b-background)">{{ $item['name'] }}</h3>
              <p class="mb-6 text-(--b-background)">{{ $item['text'] }}</p>
            </div>
            <div>
              <span class="pb-price text-(--b-background)">{{ $item['price'] }}</span>
              <span>{{ $item['extra_text'] }}</span>
              <span class="text-(--b-background)">{{ $item['period'] }}</span>
              <span class="text-(--b-background)">{{ $item['extra_text_2'] }}</span>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn mt-6 w-full'])
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-(--b-accent)" viewbox="0 0 10 10" preserveaspectratio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</sectionx-data="{>
