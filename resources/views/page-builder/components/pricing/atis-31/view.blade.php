<div class="overflow-x-clip">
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
      <div class="mb-16 w-full flex flex-wrap items-center">
        <div class="w-full lg:w-1/2">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-(--b-button-text) font-bold">{{ $data['badge'] }}</span>
          @endif
          <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading text-(--b-button-text)">{{ $data['title'] }}</h2>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2">
          <p class="max-w-xs lg:mx-auto text-(--b-button-text) leading-loose">{{ $data['subtitle'] }}</p>
        </div>
        @endif
      </div>
      <div class="flex flex-wrap">
        @foreach ($data['plans'] as $item)
        <div class="mb-8 w-full p-8 flex flex-wrap items-center bg-(--b-heading) rounded-sm shadow-sm text-(--b-background)">
          <div class="w-full lg:w-1/5 px-3 self-start">
            <h3 class="mb-4 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['name'] }}</h3>
          </div>
          <div class="w-full lg:w-2/5 px-3">
            <ul class="mb-4 text-(--b-background)">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="mb-4 flex">
                <svg class="mr-2 w-5 h-5 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="w-full lg:w-1/5 px-3 lg:text-center">
            <span class="text-4xl font-bold">{{ $item['text'] }}</span>
          </div>
          <div class="w-full lg:w-1/5 px-3">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn inline-block mt-4 lg:mt-0 py-2 px-6 font-bold leading-loose'])</div>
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
</div>
