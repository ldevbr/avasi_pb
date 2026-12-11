<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-8 bg-(--b-background) text-center shadow-sm rounded-sm">
          <svg class="w-12 h-12 mx-auto mb-2 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          @if ($elements['badge'] && filled($data['badge']))
          <p class="mb-2 text-xs md:text-base text-(--b-text)">{{ $data['badge'] }}</p>
          @endif
          <span class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['title'] }}</span>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-8 bg-(--b-background) text-center shadow-sm rounded-sm">
          <svg class="w-12 h-12 mx-auto mb-2 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path>
          </svg>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-2 text-xs md:text-base text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-8 bg-(--b-background) text-center shadow-sm rounded-sm">
          <svg class="w-12 h-12 mx-auto mb-2 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
          </svg>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-2 text-xs md:text-base text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <span class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_3'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-8 bg-(--b-background) text-center shadow-sm rounded-sm">
          <svg class="w-12 h-12 mx-auto mb-2 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="mb-2 text-xs md:text-base text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <span class="text-3xl lg:text-4xl font-bold font-heading">{{ $data['extra_text_5'] }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
