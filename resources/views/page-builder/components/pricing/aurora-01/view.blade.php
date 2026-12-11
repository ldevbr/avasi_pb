<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-md lg:max-w-6xl mx-auto">
      <div class="flex flex-wrap items-end -mx-4 mb-24">
        <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
          <div class="max-w-sm sm:max-w-md">
            <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-semibold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex items-center lg:justify-end">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="font-medium text-(--b-heading)">{{ $data['extra_text'] }}</span>
            @endif
            <div class="inline-flex items-center h-6 px-px mx-4 bg-(--b-accent) rounded-full">
              <span class="inline-block w-5 h-5 rounded-full focus:outline-hidden bg-(--b-heading) text-(--b-background)"></span>
              <span class="inline-block w-5 h-5 rounded-full focus:outline-hidden"></span>
            </div>
            <div class="flex items-center">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="font-medium text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="inline-block ml-2 px-2 py-px bg-(--b-surface) text-xs text-(--b-heading) rounded-full">{{ $data['extra_text_3'] }}</span>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-18 lg:mb-0">
          <div class="h-full p-8 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-xl">
            <div class="text-center mb-8">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h5 class="text-xl font-medium text-(--b-background)/50 mb-4">{{ $data['extra_text_4'] }}</h5>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <div class="mb-4">{{ $data['extra_text_5'] }}</div>
              @endif
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="text-(--b-background)/70">{{ $data['extra_text_6'] }}</span>
              @endif
            </div>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary flex justify-center items-center w-full h-12 mb-8 p-1 text-center text-base border font-semibold'])
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="flex items-center mb-4">
                <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                  <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="white"></path>
                  </svg>
                </div>
                <span class="text-(--b-background)/50">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0 -mt-10">
          <div class="relative h-full pt-10">
            @if ($elements['note'] && filled($data['note']))
            <div class="absolute top-0 bottom-0 inset-0 left-0 w-full h-full pt-2 px-2 text-center rounded-xl bg-(--b-heading)/5">
              <span class="text-xs font-semibold text-(--b-background)/50">{{ $data['note'] }}</span>
            </div>
            @endif
            <div class="relative h-full p-8 bg-(--b-heading)/5 border border-(--b-background)/20 rounded-xl">
              <div class="text-center mb-8">
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <h5 class="text-xl font-medium text-(--b-background)/50 mb-4">{{ $data['extra_text_7'] }}</h5>
                @endif
                @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                <div class="mb-4">{{ $data['extra_text_8'] }}</div>
                @endif
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <span class="text-(--b-background)/70">{{ $data['extra_text_9'] }}</span>
                @endif
              </div>
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary group relative w-full h-12 mb-8 flex items-center justify-center px-5 p-px font-bold'])
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <ul>
                @foreach ($data['items_2'] as $item)
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="white"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-background)/50">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="h-full p-8 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-xl">
            <div class="text-center mb-8">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <h5 class="text-xl font-medium text-(--b-background)/50 mb-4">{{ $data['extra_text_10'] }}</h5>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <div class="mb-4">
                <span class="text-5xl font-semibold text-(--b-background)/50 tracking-tighter">{{ $data['extra_text_11'] }}</span>
              </div>
              @endif
              @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
              <span class="text-(--b-background)/70">{{ $data['extra_text_12'] }}</span>
              @endif
            </div>
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary flex justify-center items-center w-full h-12 mb-8 p-1 text-center text-base border font-semibold'])
            @endif
            @if ($elements['items_3'] && filled($data['items_3']))
            <ul>
              @foreach ($data['items_3'] as $item)
              <li class="flex items-center mb-4">
                <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                  <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="white"></path>
                  </svg>
                </div>
                <span class="text-(--b-background)/50">{{ $item['text'] }}</span>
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
