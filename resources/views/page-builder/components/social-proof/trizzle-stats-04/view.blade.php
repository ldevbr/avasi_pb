<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xs sm:max-w-none mx-auto rounded-xl">
      <div class="flex flex-wrap">
        <div class="w-full sm:w-1/2 lg:w-1/4 pl-4 md:pl-8 xl:pl-10 border-b lg:border-b-0 sm:border-r border-(--b-text)/20">
          <div class="py-5 px-6">
            @if ($elements['badge'] && filled($data['badge']))
            <h5 class="text-sm font-semibold text-(--b-text) mb-6 leading-normal tracking-wide">{{ $data['badge'] }}</h5>
            @endif
            <div class="flex flex-wrap items-center mb-1 -m-2">
              <div class="w-auto p-2">
                <h4 class="text-2xl text-(--b-heading) font-bold tracking-wide">{{ $data['title'] }}</h4>
              </div>
              <div class="w-auto p-2">
                <div class="inline-flex px-2 h-7 items-center justify-center text-(--b-button-text) bg-(--b-accent) rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.00002 3.33337V12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.6667 10L8.00002 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.33334 10L8.00001 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  @if ($elements['subtitle'] && filled($data['subtitle']))
                  <span class="text-xs font-medium">{{ $data['subtitle'] }}</span>
                  @endif
                </div>
              </div>
            </div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-xs font-semibold text-(--b-text)">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 pl-4 md:pl-8 xl:pl-10 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
          <div class="py-5 px-6">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h5 class="text-sm font-semibold text-(--b-text) mb-6 leading-normal tracking-wide">{{ $data['extra_text_2'] }}</h5>
            @endif
            <div class="flex flex-wrap items-center mb-1 -m-2">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <div class="w-auto p-2">
                <h4 class="text-2xl text-(--b-heading) font-bold tracking-wide">{{ $data['extra_text_3'] }}</h4>
              </div>
              @endif
              <div class="w-auto p-2">
                <div class="inline-flex px-2 h-7 items-center justify-center text-(--b-button-text) bg-(--b-accent) rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.00002 3.33337V12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.6667 10L8.00002 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.33334 10L8.00001 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                  <span class="text-xs font-medium">{{ $data['extra_text_4'] }}</span>
                  @endif
                </div>
              </div>
            </div>
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <p class="text-xs font-semibold text-(--b-text)">{{ $data['extra_text_5'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 pl-4 md:pl-8 xl:pl-10 border-b md:border-b-0 sm:border-r border-(--b-text)/20">
          <div class="py-5 px-6">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h5 class="text-sm font-semibold text-(--b-text) mb-6 leading-normal tracking-wide">{{ $data['extra_text_6'] }}</h5>
            @endif
            <div class="flex flex-wrap items-center mb-1 -m-2">
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <div class="w-auto p-2">
                <h4 class="text-2xl text-(--b-heading) font-bold tracking-wide">{{ $data['extra_text_7'] }}</h4>
              </div>
              @endif
              <div class="w-auto p-2">
                <div class="inline-flex px-2 h-7 items-center justify-center text-(--b-button-text) bg-(--b-accent) rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 3.33337V12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.6667 6.00004L8 3.33337" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.33334 6.00004L8.00001 3.33337" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                  <span class="text-xs font-medium">{{ $data['extra_text_8'] }}</span>
                  @endif
                </div>
              </div>
            </div>
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <p class="text-xs font-semibold text-(--b-text)">{{ $data['extra_text_9'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 pl-4 md:pl-8 xl:pl-10">
          <div class="py-5 px-6">
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <h5 class="text-sm font-semibold text-(--b-text) mb-6 leading-normal tracking-wide">{{ $data['extra_text_10'] }}</h5>
            @endif
            <div class="flex flex-wrap items-center mb-1 -m-2">
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <div class="w-auto p-2">
                <h4 class="text-2xl text-(--b-heading) font-bold tracking-wide">{{ $data['extra_text_11'] }}</h4>
              </div>
              @endif
              <div class="w-auto p-2">
                <div class="inline-flex px-2 h-7 items-center justify-center text-(--b-button-text) bg-(--b-accent) rounded-full">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.00002 3.33337V12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.6667 10L8.00002 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M5.33334 10L8.00001 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                  <span class="text-xs font-medium">{{ $data['extra_text_12'] }}</span>
                  @endif
                </div>
              </div>
            </div>
            @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
            <p class="text-xs font-semibold text-(--b-text)">{{ $data['extra_text_13'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
