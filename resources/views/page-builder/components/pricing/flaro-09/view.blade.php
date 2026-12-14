<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-16 flex flex-wrap justify-between -m-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-auto p-4">
        <div class="md:max-w-md">
          <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
        </div>
      </div>
      @endif
      <div class="w-auto p-4">
        <div class="inline-flex items-center max-w-max">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
          <span class="mx-3">
            <div class="p-0.5 w-9 h-5 bg-(--b-accent) rounded-full">
              <div class="relative">
              </div>
            </div>
          </span>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
    </div>
    <div class="pb-card overflow-hidden border border-(--b-text)/20">
      <div class="flex flex-wrap divide-y md:divide-x lg:divide-y-0 divide-(--b-text)/20">
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="text-sm mb-3 inline-block text-(--b-accent) uppercase">{{ $data['extra_text_3'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h3 class="mb-1 text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-9 w-full ease-in-out'])
            @if ($elements['items_2'] && filled($data['items_2']))
            <ul>
              @foreach ($data['items_2'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p>{{ $item['text'] }}</p>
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
              <span class="text-sm mb-3 inline-block text-(--b-accent) uppercase">{{ $data['note'] }}</span>
              @endif
              @if ($elements['items_3'] && filled($data['items_3']))
              @foreach ($data['items_3'] as $item)
              <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
              @endforeach
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <h3 class="mb-1 text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
              @endif
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary mb-9 w-full ease-in-out'])
              @endif
              @if ($elements['items_4'] && filled($data['items_4']))
              <ul>
                @foreach ($data['items_4'] as $item)
                <li class="mb-4 flex items-center">
                  <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  <p>{{ $item['text'] }}</p>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <span class="text-sm mb-3 inline-block text-(--b-accent) uppercase">{{ $data['extra_text_6'] }}</span>
            @endif
            @if ($elements['items_5'] && filled($data['items_5']))
            @foreach ($data['items_5'] as $item)
            <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <h3 class="mb-1 text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn mb-9 w-full ease-in-out'])
            @endif
            @if ($elements['items_6'] && filled($data['items_6']))
            <ul>
              @foreach ($data['items_6'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p>{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4">
          <div class="px-9 pt-8 pb-11 h-full bg-(--b-background)/90">
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <span class="text-sm mb-3 inline-block text-(--b-accent) uppercase">{{ $data['extra_text_8'] }}</span>
            @endif
            @if ($elements['items_7'] && filled($data['items_7']))
            @foreach ($data['items_7'] as $item)
            <p class="mb-6 text-(--b-text)">{{ $item['text'] }}</p>
            @endforeach
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <h3 class="mb-1 text-(--b-heading)">{{ $data['extra_text_9'] }}</h3>
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary mb-9 w-full ease-in-out'])
            @endif
            @if ($elements['items_8'] && filled($data['items_8']))
            <ul>
              @foreach ($data['items_8'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1666L15.8337 5.83325" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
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
</div>
