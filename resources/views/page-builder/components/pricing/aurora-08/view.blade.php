<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-md lg:max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex justify-center mb-8">
        <div class="inline-flex items-center p-1 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-lg">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-4 mr-1 py-2.5 text-sm border'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-4 py-2.5 text-sm font-medium bg-transparent border border-transparent'])
          @endif
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4">
          <div class="p-8 bg-(--b-heading) border border-(--b-background)/20 rounded-xl shadow-xl text-(--b-background)">
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15 3.6V14.4C15 14.7314 14.7314 15 14.4 15H3.6C3.26863 15 3 14.7314 3 14.4V3.6C3 3.26863 3.26863 3 3.6 3H14.4C14.7314 3 15 3.26863 15 3.6Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M13.5 21H16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21 13.5V16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21 19.5V20.4C21 20.7314 20.7314 21 20.4 21H19.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M10.5 21H9.6C9.26863 21 9 20.7314 9 20.4V19.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M19.5 9H20.4C20.7314 9 21 9.26863 21 9.6V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M16.5 9H9.6C9.26863 9 9 9.26863 9 9.6V16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['note'] && filled($data['note']))
              <span class="text-base font-semibold uppercase">{{ $data['note'] }}</span>
              @endif
            </div>
            <div class="flex items-end mb-4">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="mr-2 text-5xl font-semibold tracking-tighter">{{ $data['extra_text'] }}</span>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="inline-block pb-2 text-lg text-(--b-background)">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="block text-(--b-background) mb-8">{{ $data['extra_text_3'] }}</span>
            @endif
            <div class="p-4 mb-8 border border-(--b-background)/20 rounded-xl">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span class="block mb-4 text-sm font-semibold">{{ $data['extra_text_4'] }}</span>
              @endif
              @if ($elements['items'] && filled($data['items']))
              <ul>
                @foreach ($data['items'] as $item)
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading) rounded-full text-(--b-background)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-sm">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary flex items-center justify-center w-full h-12 px-4 text-center text-base font-bold border shadow-xs'])
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="relative p-8 bg-(--b-heading) border border-(--b-background)/20 rounded-xl shadow-xl text-(--b-background)">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <span class="absolute top-0 right-0 m-8 inline-block px-2.5 leading-relaxed text-sm text-(--b-heading) bg-(--b-surface) uppercase rounded-full">{{ $data['extra_text_5'] }}</span>
            @endif
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.5 15H9.6C9.26863 15 9 15.2686 9 15.6V20.4C9 20.7314 9.26863 21 9.6 21H20.4C20.7314 21 21 20.7314 21 20.4V9.6C21 9.26863 20.7314 9 20.4 9H15.6C15.2686 9 15 9.26863 15 9.6V10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M13.5 15H14.4C14.7314 15 15 14.7314 15 14.4V13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M9 13.5V14.4C9 14.7314 8.73137 15 8.4 15H3.6C3.26863 15 3 14.7314 3 14.4V3.6C3 3.26863 3.26863 3 3.6 3H14.4C14.7314 3 15 3.26863 15 3.6V8.4C15 8.73137 14.7314 9 14.4 9H13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M9 10.5V9.6C9 9.26863 9.26863 9 9.6 9H10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="text-base font-semibold uppercase">{{ $data['extra_text_6'] }}</span>
              @endif
            </div>
            <div class="flex items-end mb-4">
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <span class="mr-2 text-5xl font-semibold tracking-tighter">{{ $data['extra_text_7'] }}</span>
              @endif
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <span class="inline-block pb-2 text-lg text-(--b-background)">{{ $data['extra_text_8'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <span class="block text-(--b-background) mb-8">{{ $data['extra_text_9'] }}</span>
            @endif
            <div class="p-4 mb-8 border border-(--b-background)/20 rounded-xl">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <span class="block mb-4 text-sm font-semibold">{{ $data['extra_text_10'] }}</span>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <ul>
                @foreach ($data['items_2'] as $item)
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading) rounded-full text-(--b-background)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-sm">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn group relative flex items-center justify-center px-5 h-12 font-bold'])
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="p-8 bg-(--b-heading) border border-(--b-background)/20 rounded-xl shadow-xl text-(--b-background)">
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15 9H20.4C20.7314 9 21 9.26863 21 9.6V20.4C21 20.7314 20.7314 21 20.4 21H9.6C9.26863 21 9 20.7314 9 20.4V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M15 9V3.6C15 3.26863 14.7314 3 14.4 3H3.6C3.26863 3 3 3.26863 3 3.6V14.4C3 14.7314 3.26863 15 3.6 15H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <span class="text-base font-semibold uppercase">{{ $data['extra_text_11'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
            <div class="mb-4">
              <span class="text-5xl font-semibold tracking-tighter">{{ $data['extra_text_12'] }}</span>
            </div>
            @endif
            @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
            <span class="block text-(--b-background) mb-8">{{ $data['extra_text_13'] }}</span>
            @endif
            <div class="p-4 mb-8 border border-(--b-background)/20 rounded-xl">
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <span class="block mb-4 text-sm font-semibold">{{ $data['extra_text_14'] }}</span>
              @endif
              @if ($elements['items_3'] && filled($data['items_3']))
              <ul>
                @foreach ($data['items_3'] as $item)
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading) rounded-full text-(--b-background)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="currentColor"></path>
                    </svg>
                  </div>
                  <span class="text-sm">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary flex items-center justify-center w-full h-12 px-4 text-center text-base font-bold border shadow-xs'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
