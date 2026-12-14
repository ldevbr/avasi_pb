<div class="overflow-x-clip">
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
      <div class="mb-16 max-w-xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="flex flex-wrap -mx-4 -mb-8">
        @foreach ($data['questions'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8">
          <div class="pb-card h-full p-8 bg-(--b-heading) shadow-sm text-(--b-background)">
            <div class="mb-6 flex items-start">
              <span class="mr-4 inline-block p-3 rounded-full bg-(--b-heading)/10">
                <svg class="w-6 h-6 text-(--b-background)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
              </span>
              <h3 class="pb-heading text-(--b-background)">{{ $item['question'] }}</h3>
            </div>
            <p class="text-(--b-background)">{{ $item['answer'] }}</p>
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
</div>
