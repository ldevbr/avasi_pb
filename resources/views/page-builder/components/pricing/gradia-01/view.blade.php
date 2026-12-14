<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xl">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-3 text-(--b-text)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-16 text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap">
      <div class="w-full md:w-1/3">
        <div class="pb-card pt-8 px-11 xl:px-20 pb-10 bg-transparent border-b md:border-b-0 md:border-r border-(--b-text)/20">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="pb-lead mb-0.5 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-sm mb-5 text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
          <div class="mb-9 flex">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="mr-1 mt-0.5 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="self-end">{{ $data['extra_text_4'] }}</span>
            @endif
          </div>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <div class="p-1">
            <div class="group relative mb-9 p-px w-full font-heading font-semibold text-xs text-(--b-heading) uppercase overflow-hidden rounded-md">
              <div class="pb-card p-4 bg-(--b-surface) overflow-hidden">
                <p class="relative z-10">{{ $data['extra_text_5'] }}</p>
              </div>
            </div>
          </div>
          @endif
          @if ($elements['items'] && filled($data['items']))
          <ul>
            @foreach ($data['items'] as $item)
            <li class="flex items-center font-heading mb-3 font-medium text-base text-(--b-heading)">
              <svg class="mr-2.5" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.58301 11.9167L8.24967 15.5834L17.4163 6.41669" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <p>{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3">
        <div class="pt-8 px-11 xl:px-20 pb-10 bg-transparent">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <h3 class="mb-0.5 text-(--b-heading)">{{ $data['extra_text_6'] }}</h3>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <p class="text-sm mb-5 text-(--b-text)">{{ $data['extra_text_7'] }}</p>
          @endif
          <div class="mb-9 flex">
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <span class="mr-1 mt-0.5 text-(--b-heading)">{{ $data['extra_text_8'] }}</span>
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <span class="text-(--b-heading)">{{ $data['extra_text_9'] }}</span>
            @endif
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <span class="self-end">{{ $data['extra_text_10'] }}</span>
            @endif
          </div>
          @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
          <div class="p-1">
            <div class="group relative mb-9 p-px w-full font-heading font-semibold text-xs text-(--b-heading) uppercase overflow-hidden rounded-md">
              <div class="pb-card p-4 bg-(--b-surface) overflow-hidden">
                <p class="relative z-10">{{ $data['extra_text_11'] }}</p>
              </div>
            </div>
          </div>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul>
            @foreach ($data['items_2'] as $item)
            <li class="flex items-center font-heading mb-3 font-medium text-base text-(--b-heading)">
              <svg class="mr-2.5" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.58301 11.9167L8.24967 15.5834L17.4163 6.41669" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <p>{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3">
        <div class="pb-card relative pt-8 px-11 pb-10 bg-(--b-background) shadow-2xl">
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <p class="text-sm absolute right-2 top-2 px-2.5 py-1 max-w-max bg-(--b-surface) uppercase rounded-full text-(--b-heading)">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
          <h3 class="mb-0.5 text-(--b-heading)">{{ $data['extra_text_12'] }}</h3>
          @endif
          <div class="mb-9 flex">
            @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
            <span class="mr-1 mt-0.5 text-(--b-heading)">{{ $data['extra_text_13'] }}</span>
            @endif
            @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
            <span class="text-(--b-heading)">{{ $data['extra_text_14'] }}</span>
            @endif
            @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
            <span class="self-end">{{ $data['extra_text_15'] }}</span>
            @endif
          </div>
          @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
          <div class="group relative mb-9">
            <div class="p-1 w-full font-heading font-semibold text-xs text-(--b-heading) uppercase overflow-hidden rounded-md">
              <div class="relative z-10 p-4 overflow-hidden rounded-md">
                <p>{{ $data['extra_text_16'] }}</p>
              </div>
            </div>
          </div>
          @endif
          @if ($elements['items_4'] && filled($data['items_4']))
          <ul>
            @foreach ($data['items_4'] as $item)
            <li class="flex items-center font-heading mb-3 font-medium text-base text-(--b-heading)">
              <svg class="mr-2.5" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.58301 11.9167L8.24967 15.5834L17.4163 6.41669" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <p>{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
