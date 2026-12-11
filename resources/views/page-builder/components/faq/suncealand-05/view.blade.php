<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
        <div class="sm:max-w-sm">
          <div class="inline-flex px-5 py-2 items-center mb-8 bg-(--b-accent)/10 rounded-full">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="text-5xl sm:text-7xl md:text-8xl font-heading font-semibold mb-18 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-2xl mb-18">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) rounded-sm text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                <span class="text-base font-semibold uppercase">{{ $data['extra_text'] }}</span>
              </div>
            </div>
          </span>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="lg:max-w-lg xl:max-w-3xl lg:ml-auto lg:pt-52">
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <h4 class="relative inline-block text-3xl font-medium text-(--b-heading)">
                  <span class="relative z-10">{{ $data['extra_text_2'] }}</span>
                </h4>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="group-hover:block mt-5 text-lg">{{ $data['extra_text_3'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center border-2 border-(--b-text)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="currentColor"></path>
                    </svg>
                </span>
              </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <h4 class="relative inline-block text-3xl font-medium text-(--b-heading)">
                  <span class="relative z-10">{{ $data['extra_text_4'] }}</span>
                </h4>
                @endif
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="group-hover:block mt-5 text-lg">{{ $data['extra_text_5'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center border-2 border-(--b-text)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="currentColor"></path>
                    </svg>
                </span>
              </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <h4 class="relative inline-block text-3xl font-medium text-(--b-heading)">
                  <span class="relative z-10">{{ $data['extra_text_6'] }}</span>
                </h4>
                @endif
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="group-hover:block mt-5 text-lg">{{ $data['extra_text_7'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center border-2 border-(--b-text)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="currentColor"></path>
                    </svg>
                </span>
            </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                <h4 class="relative inline-block text-3xl font-medium text-(--b-heading)">
                  <span class="relative z-10">{{ $data['extra_text_8'] }}</span>
                </h4>
                @endif
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="group-hover:block mt-5 text-lg">{{ $data['extra_text_9'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center border-2 border-(--b-text)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="currentColor"></path>
                    </svg>
                </span>
            </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                <h4 class="relative inline-block text-3xl font-medium text-(--b-heading)">
                  <span class="relative z-10">{{ $data['extra_text_10'] }}</span>
                </h4>
                @endif
                @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="group-hover:block mt-5 text-lg">{{ $data['extra_text_11'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center border-2 border-(--b-text)/20 rounded-full">
                <span class="inline-block transform">
                    <svg width="16" height="10" viewbox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="currentColor"></path>
                    </svg>
                </span>
            </div>
            </div>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
