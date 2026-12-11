<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
        <div class="max-w-sm">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-sm font-semibold uppercase">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading text-3xl sm:text-4xl mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg leading-8">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="lg:max-w-2xl ml-auto">
            <div class="flex flex-col sm:flex-row mb-8 border-b border-(--b-text)/20">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block pt-4 pb-5 mr-8 font-heading font-medium border-b-2'])
                @if ($elements['secondary_button'])
                @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block pt-4 pb-5 mr-8 font-heading border-b-2 border-transparent'])
                @endif
                @if ($elements['link'])
                @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block pt-4 pb-5 mr-8 font-heading border-b-2 border-transparent'])
                @endif
                @if ($elements['link_2'])
                @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block pt-4 pb-5 mr-8 font-heading border-b-2 border-transparent'])
                @endif
            </div>
          <span class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            @if ($elements['note'] && filled($data['note']))
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $data['note'] }}</div>
            </div>
            @endif
            <div class="px-6 pt-1 mr-auto">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="font-heading text-lg text-(--b-heading)">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <div class="overflow-hidden h-0 duration-500">
                  <p class="leading-7 mt-4">{{ $data['extra_text_2'] }}</p>
              </div>
              @endif
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </span>
          <span class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $data['extra_text_3'] }}</div>
            </div>
            @endif
            <div class="px-6 pt-1 mr-auto">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h3 class="font-heading text-lg text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <div class="overflow-hidden h-0 duration-500">
                  <p class="leading-7 mt-4">{{ $data['extra_text_5'] }}</p>
              </div>
              @endif
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </span>
          <span class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $data['extra_text_6'] }}</div>
            </div>
            @endif
            <div class="px-6 pt-1 mr-auto">
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <h3 class="font-heading text-lg text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
              @endif
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <div class="overflow-hidden h-0 duration-500">
                  <p class="leading-7 mt-4">{{ $data['extra_text_8'] }}</p>
              </div>
              @endif
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </span>
          <span class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $data['extra_text_9'] }}</div>
            </div>
            @endif
            <div class="px-6 pt-1 mr-auto">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <h3 class="font-heading text-lg text-(--b-heading)">{{ $data['extra_text_10'] }}</h3>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <div class="overflow-hidden h-0 duration-500">
                  <p class="leading-7 mt-4">{{ $data['extra_text_11'] }}</p>
              </div>
              @endif
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </span>
          <span class="flex w-full pt-4 pb-6 px-4 mb-4 text-left rounded-sm">
            @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
            <div class="shrink-0">
              <div class="flex items-center justify-center w-8 h-8 text-xs font-medium rounded-xs">{{ $data['extra_text_12'] }}</div>
            </div>
            @endif
            <div class="px-6 pt-1 mr-auto">
              @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
              <h3 class="font-heading text-lg text-(--b-heading)">{{ $data['extra_text_13'] }}</h3>
              @endif
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <div class="overflow-hidden h-0 duration-500">
                  <p class="leading-7 mt-4">{{ $data['extra_text_14'] }}</p>
              </div>
              @endif
            </div>
            <div class="shrink-0 pt-2">
                <span class="inline-block transform">
                    <svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L7.99997 8L0.999968 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
