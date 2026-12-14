  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xs sm:max-w-none mx-auto rounded-xl">
      <div class="flex flex-wrap">
        @foreach ($data['items'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/4 pl-4 md:pl-8 xl:pl-10 border-b lg:border-b-0 sm:border-r border-(--b-text)/20">
          <div class="py-5 px-6">
            <h5 class="pb-heading text-(--b-text) mb-6">{{ $item['title'] }}</h5>
            <div class="flex flex-wrap items-center mb-1 -m-2">
              <div class="w-auto p-2">
                <h4 class="text-(--b-heading)">{{ $item['text'] }}</h4>
              </div>
              <div class="w-auto p-2">
                <div class="inline-flex px-2 h-7 items-center justify-center text-(--b-button-text) bg-(--b-accent) rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.00002 3.33337V12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.6667 10L8.00002 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.33334 10L8.00001 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  <span class="text-sm">{{ $item['extra_text'] }}</span>
                </div>
              </div>
            </div>
            <p class="text-sm text-(--b-text)">{{ $item['extra_text_2'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
