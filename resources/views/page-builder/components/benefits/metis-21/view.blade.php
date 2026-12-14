<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full lg:w-1/3 mb-12 md:mb-16 px-3">
        <div class="max-w-md lg:max-w-xs">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow pb-card inline-block py-1 px-3 text-(--b-accent) bg-(--b-accent)/10">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-3 text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      <div class="flex flex-wrap w-full lg:w-2/3 px-3">
        @foreach ($data['benefits'] as $item)
        <div class="w-full md:w-1/2 px-3 mb-12">
          <div class="flex flex-col items-start">
            <div class="p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
              <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <div class="mt-6">
              <h3 class="pb-heading mb-3 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
