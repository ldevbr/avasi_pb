<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap mb-24 -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="p-10 bg-(--b-accent) rounded-3xl">
          <h2 class="text-(--b-button-text) text-4xl lg:text-6xl font-bold font-heading mb-6">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-button-text) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          <div class="p-4 bg-(--b-accent) rounded-3xl flex items-center justify-between flex-wrap gap-4 mb-10">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-button-text) text-lg font-medium">{{ $data['extra_text'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary w-full sm:w-auto text-center h-14 py-4 px-6 border shadow-sm flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none"><path d="M5.50002 10H15.9167M15.9167 10L10.9167 5M15.9167 10L10.9167 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          </div>
          @if ($elements['note'] && filled($data['note']))
          <h2 class="text-(--b-button-text) text-lg font-bold font-heading mb-4">{{ $data['note'] }}</h2>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="flex flex-col gap-4">
            @foreach ($data['items_2'] as $item)
            <li class="flex items-center gap-4">
              <div class="w-2 h-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewbox="0 0 8 8" fill="none">
                  <g clip-path="url(#clip0_199_1928)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.21702 3.51098C7.30324 3.56048 7.37487 3.63185 7.42469 3.71788C7.4745 3.80392 7.50073 3.90157 7.50073 4.00098C7.50073 4.1004 7.4745 4.19805 7.42469 4.28409C7.37487 4.37012 7.30324 4.44149 7.21702 4.49098L1.38352 7.91948C0.994524 8.14798 0.500023 7.87348 0.500024 7.42948L0.500024 0.571984C0.500024 0.127484 0.995024 -0.146516 1.38352 0.0819844L7.21702 3.51098Z" fill="white"></path>
                  </g>
                  <defs><clippath><rect width="8" height="8" fill="white" transform="translate(8) rotate(90)"></rect></clippath></defs>
                </svg>
              </div>
              <span class="text-(--b-button-text)">{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <div class="lg:px-8">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <div class="inline-block px-3 py-1 rounded-lg border border-(--b-accent)/30 bg-(--b-accent)/10 text-(--b-accent) text-sm font-medium mb-4">{{ $data['extra_text_2'] }}</div>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="text-4xl lg:text-5xl font-bold font-heading mb-4 max-w-xs text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <p class="text-(--b-text) text-lg mb-4 max-w-md">{{ $item['text'] }}</p>
          @endforeach
          @endif
          <div class="w-full h-px bg-(--b-heading) mb-10 text-(--b-background)"></div>
          <div class="flex items-center flex-wrap gap-4">
            <div class="p-2 flex items-center justify-center bg-(--b-heading) border border-(--b-background)/20 shadow-xs rounded-xl text-(--b-background)">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                <path d="M0 10.82H32C32 19.66 24.84 26.82 16 26.82C7.16 26.82 0 19.66 0 10.82Z" fill="url(#paint0_linear_199_2333)"></path>
                <path d="M32 10.82C32 13.03 30.51 15.47 26.59 15.47C23.17 15.47 19.32 13.1 16 10.82C19.52 8.39003 23.39 5.19003 26.59 5.19003C29.86 5.18003 32 8.17003 32 10.82Z" fill="url(#paint1_linear_199_2333)"></path>
                <path d="M0 10.82C0 13.03 1.49 15.47 5.41 15.47C8.83 15.47 12.68 13.1 16 10.82C12.48 8.38999 8.61 5.17999 5.41 5.17999C2.14 5.17999 0 8.16999 0 10.82Z" fill="url(#paint2_linear_199_2333)"></path>
                <defs><lineargradient x1="16" y1="13.371" x2="16" y2="26.161" gradientunits="userSpaceOnUse"><stop stop-color="#00D924"><stop offset="1" stop-color="#00CB1B"></stop></stop></lineargradient><lineargradient x1="24" y1="5.37103" x2="24" y2="16.756" gradientunits="userSpaceOnUse"><stop offset="0.156" stop-color="#009C00"><stop offset="1" stop-color="#00BE20"></stop></stop></lineargradient><lineargradient x1="8" y1="17.251" x2="8" y2="4.87599" gradientunits="userSpaceOnUse"><stop stop-color="#FFE37D"><stop offset="1" stop-color="#FFC900"></stop></stop></lineargradient></defs>
              </svg>
            </div>
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-text) text-sm max-w-sm">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
    <h2 class="text-4xl font-bold font-heading mb-14 text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
    @endif
    @if ($elements['items'] && filled($data['items']))
    @foreach ($data['items'] as $item)
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4">
        <div class="py-12 border-b border-(--b-accent)/30 h-full">
          <h2 class="text-xl font-bold font-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h2>
          <p class="text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="py-12 border-b border-(--b-accent)/30 h-full">
          <h2 class="text-xl font-bold font-heading mb-2 text-(--b-heading)">{{ $item['extra_text'] }}</h2>
          <p class="text-(--b-text)">{{ $item['extra_text_2'] }}</p>
        </div>
      </div>
    </div>
    @endforeach
    @endif
    </div>
</div>
