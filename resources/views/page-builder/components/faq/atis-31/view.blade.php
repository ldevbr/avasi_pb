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
      <div class="mb-16 max-w-xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-(--b-button-text) font-bold">{{ $data['badge'] }}</span>
        @endif
        <h2 class="text-(--b-button-text) text-5xl font-bold">{{ $data['title'] }}</h2>
      </div>
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['questions'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8">
          <div class="h-full p-8 bg-(--b-heading) rounded-sm shadow-sm text-(--b-background)">
            <div class="mb-6 flex items-start">
              <span class="mr-4 inline-block p-3 rounded-full bg-(--b-accent)">
                <svg class="w-6 h-6 text-(--b-button-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
              </span>
              <h3 class="text-xl font-bold text-(--b-heading)">{{ $item['question'] }}</h3>
            </div>
            <p class="text-(--b-background)/70 leading-loose">{{ $item['answer'] }}</p>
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
</div>
