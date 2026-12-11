<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="mt-4">
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_6'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
            @endif
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_8'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_9'] }}</h3>
            @endif
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_10'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_11'] }}</h3>
            @endif
            @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_12'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_13'] }}</h3>
            @endif
            @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_14'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-8 md:mb-12">
        <div class="flex items-start">
          <div class="mr-6 p-3 bg-(--b-accent) rounded-full text-(--b-button-text)">
            <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
            </svg>
          </div>
          <div class="mt-4">
            @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
            <h3 class="mb-3 text-xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_15'] }}</h3>
            @endif
            @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
            <p class="text-(--b-text) leading-loose">{{ $data['extra_text_16'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
