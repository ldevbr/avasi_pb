<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="max-w-lg">
          <h2 class="mb-5 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-11 text-(--b-text) text-base">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <ul>
            @foreach ($data['items'] as $item)
            <li class="flex items-center mb-5 text-base text-(--b-heading)">
              <svg class="mr-2.5" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="9" cy="9" r="8.5" stroke="white"></circle>
                <path d="M5.5 9.5L7.5 11.5L12.5 6.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <p>{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-lg ml-auto"><span>
            <div class="mb-5 p-px bg-gradient-cyan rounded-md">
              <div class="p-4 bg-(--b-surface) rounded-md">
                <div class="flex flex-wrap justify-between -m-3">
                  <div class="w-auto p-3">
                    <div class="flex flex-wrap items-center -m-3">
                      <div class="w-auto p-3"></div>
                      <div class="w-auto p-3">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h3 class="mb-1 font-heading font-medium text-(--b-heading) text-xl">{{ $data['extra_text'] }}</h3>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="text-(--b-text) text-base">{{ $data['extra_text_2'] }}</p>
                        @endif
                      </div>
                    </div>
                  </div>
                  @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                  <div class="w-auto p-3">
                    <p class="font-heading px-3 py-1.5 font-semibold text-xs text-(--b-text) bg-(--b-surface) tracking-px uppercase rounded-full">{{ $data['extra_text_3'] }}</p>
                  </div>
                  @endif
                </div>
              </div>
            </div></span><span>
            <div class="mb-5 p-4 bg-(--b-background) border border-(--b-text)/20 rounded-md">
              <div class="flex flex-wrap justify-between -m-3">
                <div class="w-auto p-3">
                  <div class="flex flex-wrap items-center -m-3">
                    <div class="w-auto p-3"></div>
                    <div class="w-auto p-3">
                      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                      <h3 class="mb-1 font-heading font-medium text-(--b-heading) text-xl">{{ $data['extra_text_4'] }}</h3>
                      @endif
                      @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                      <p class="text-(--b-text) text-base">{{ $data['extra_text_5'] }}</p>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div></span>
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <div class="group relative">
            <span class="p-1 w-full font-heading font-semibold text-xs text-(--b-background) uppercase tracking-px overflow-hidden rounded-md">
              <div class="relative px-9 py-5 bg-gradient-green overflow-hidden rounded-md">
                <p class="relative z-10">{{ $data['extra_text_6'] }}</p>
              </div>
            </span>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
