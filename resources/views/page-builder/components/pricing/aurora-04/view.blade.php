<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container max-w-md">
      <div class="flex flex-wrap items-end -mx-4 mb-24">
        <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
          <div class="max-w-sm sm:max-w-md">
            <h1 class="pb-title text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex justify-end">
            <div class="pb-card inline-flex items-center p-1 bg-(--b-heading)/10">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mr-1'])
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary bg-transparent border-transparent'])
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="pb-card p-8 bg-(--b-heading)/10 border border-(--b-background)/20">
            <h5 class="pb-heading text-(--b-heading) mb-4">{{ $item['name'] }}</h5>
            <span class="pb-price block mb-2 text-(--b-heading)">{{ $item['price'] }}</span>
            <span class="block mb-6 text-(--b-heading)/70">{{ $item['period'] }}</span>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full mb-8'])
            <span class="text-sm block mb-4 text-(--b-heading)">{{ $item['text'] }}</span>
            <ul>
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-4">
                <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                  <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="white"></path>
                  </svg>
                </div>
                <span class="text-(--b-heading)">{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
        </div>
        @endforeach
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="relative p-8 bg-linear-to-br from-(--b-accent) via-(--b-background) to-(--b-background) rounded-xl">
            @if ($elements['note'] && filled($data['note']))
            <span class="text-sm absolute top-0 right-0 m-8 inline-block px-2 py-px text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['note'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h5 class="text-(--b-heading) mb-4">{{ $data['extra_text'] }}</h5>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="block mb-2 text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="block mb-6 text-(--b-text)">{{ $data['extra_text_3'] }}</span>
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary group relative w-full mb-8'])
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="text-sm block mb-4 text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="flex items-center mb-4">
                <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                  <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.5917 6.00822C15.5142 5.93011 15.4221 5.86811 15.3205 5.82581C15.219 5.7835 15.11 5.76172 15 5.76172C14.89 5.76172 14.7811 5.7835 14.6796 5.82581C14.578 5.86811 14.4858 5.93011 14.4084 6.00822L8.20004 12.2249L5.59171 9.60822C5.51127 9.53052 5.41632 9.46942 5.31227 9.42842C5.20823 9.38742 5.09713 9.36731 4.98531 9.36924C4.87349 9.37118 4.76315 9.39512 4.66058 9.4397C4.55802 9.48427 4.46524 9.54862 4.38754 9.62905C4.30984 9.70949 4.24875 9.80444 4.20774 9.90848C4.16674 10.0125 4.14663 10.1236 4.14856 10.2354C4.1505 10.3473 4.17444 10.4576 4.21902 10.5602C4.2636 10.6627 4.32794 10.7555 4.40837 10.8332L7.60837 14.0332C7.68584 14.1113 7.77801 14.1733 7.87956 14.2156C7.98111 14.2579 8.09003 14.2797 8.20004 14.2797C8.31005 14.2797 8.41897 14.2579 8.52052 14.2156C8.62207 14.1733 8.71424 14.1113 8.79171 14.0332L15.5917 7.23322C15.6763 7.15518 15.7438 7.06047 15.79 6.95506C15.8361 6.84964 15.86 6.7358 15.86 6.62072C15.86 6.50563 15.8361 6.3918 15.79 6.28638C15.7438 6.18096 15.6763 6.08625 15.5917 6.00822V6.00822Z" fill="white"></path>
                  </svg>
                </div>
                <span class="text-(--b-heading)">{{ $item['text'] }}</span>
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
