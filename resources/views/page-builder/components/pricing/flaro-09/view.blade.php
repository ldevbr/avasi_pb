<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-6 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-16 flex flex-wrap justify-between -m-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-auto p-4">
        <div class="md:max-w-md">
          <p class="text-lg text-(--b-heading) font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
        </div>
      </div>
      @endif
      <div class="w-auto p-4">
        <div class="inline-flex items-center max-w-max">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text) font-medium leading-relaxed">{{ $data['extra_text'] }}</p>
          @endif
          <span class="mx-3">
            <div class="p-0.5 w-9 h-5 bg-(--b-accent) rounded-full">
              <div class="relative">
              </div>
            </div>
          </span>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-text) font-medium leading-relaxed">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
    </div>
    <div class="overflow-hidden border border-(--b-text)/20 rounded-3xl">
      <div class="flex flex-wrap divide-y md:divide-x lg:divide-y-0 divide-(--b-text)/20">
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="mb-3 inline-block text-sm text-(--b-accent) font-semibold uppercase tracking-px leading-snug">{{ $data['extra_text_3'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-6 text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
            @endforeach
            @endif
            <h3 class="mb-1 text-4xl text-(--b-heading) font-bold leading-tight">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span>{{ $data['extra_text_4'] }}</span>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="text-(--b-text)">{{ $data['extra_text_5'] }}</span>
              @endif
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="hidden text-(--b-text)">{{ $data['extra_text_6'] }}</span>
              @endif
            </h3>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-9 py-4 px-9 w-full font-medium border ease-in-out'])
            @if ($elements['items_2'] && filled($data['items_2']))
            <ul>
              @foreach ($data['items_2'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p class="font-semibold leading-normal">{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            <div class="relative z-10">
              @if ($elements['note'] && filled($data['note']))
              <span class="mb-3 inline-block text-sm text-(--b-accent) font-semibold uppercase tracking-px leading-snug">{{ $data['note'] }}</span>
              @endif
              @if ($elements['items_3'] && filled($data['items_3']))
              @foreach ($data['items_3'] as $item)
              <p class="mb-6 text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
              @endforeach
              @endif
              <h3 class="mb-1 text-4xl text-(--b-heading) font-bold leading-tight">
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <span>{{ $data['extra_text_7'] }}</span>
                @endif
                @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                <span class="text-(--b-text)">{{ $data['extra_text_8'] }}</span>
                @endif
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <span class="hidden">{{ $data['extra_text_9'] }}</span>
                @endif
                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                <span class="hidden text-(--b-text)">{{ $data['extra_text_10'] }}</span>
                @endif
              </h3>
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary mb-9 py-4 px-9 w-full font-medium border ease-in-out'])
              @endif
              @if ($elements['items_4'] && filled($data['items_4']))
              <ul>
                @foreach ($data['items_4'] as $item)
                <li class="mb-4 flex items-center">
                  <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  <p class="font-semibold leading-normal">{{ $item['text'] }}</p>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
            <span class="mb-3 inline-block text-sm text-(--b-accent) font-semibold uppercase tracking-px leading-snug">{{ $data['extra_text_11'] }}</span>
            @endif
            @if ($elements['items_5'] && filled($data['items_5']))
            @foreach ($data['items_5'] as $item)
            <p class="mb-6 text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
            @endforeach
            @endif
            <h3 class="mb-1 text-4xl text-(--b-heading) font-bold leading-tight">
              @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
              <span>{{ $data['extra_text_12'] }}</span>
              @endif
              @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
              <span class="text-(--b-text)">{{ $data['extra_text_13'] }}</span>
              @endif
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <span class="hidden">{{ $data['extra_text_14'] }}</span>
              @endif
              @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
              <span class="hidden text-(--b-text)">{{ $data['extra_text_15'] }}</span>
              @endif
            </h3>
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn mb-9 py-4 px-9 w-full font-semibold ease-in-out'])
            @endif
            @if ($elements['items_6'] && filled($data['items_6']))
            <ul>
              @foreach ($data['items_6'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p class="font-semibold leading-normal">{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
            <span class="mb-3 inline-block text-sm text-(--b-accent) font-semibold uppercase tracking-px leading-snug">{{ $data['extra_text_16'] }}</span>
            @endif
            @if ($elements['items_7'] && filled($data['items_7']))
            @foreach ($data['items_7'] as $item)
            <p class="mb-6 text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['extra_text_17'] && filled($data['extra_text_17']))
            <h3 class="mb-1 text-4xl text-(--b-heading) font-bold leading-tight">{{ $data['extra_text_17'] }}</h3>
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary mb-9 py-4 px-9 w-full font-medium border ease-in-out'])
            @endif
            @if ($elements['items_8'] && filled($data['items_8']))
            <ul>
              @foreach ($data['items_8'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p class="font-semibold leading-normal">{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
