<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-12 md:mb-24">
    <div class="max-w-2xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
          <h2 class="text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full md:w-1/2 px-4">
          <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="flex flex-wrap">
    <div class="relative w-full lg:w-1/2">
      <div class="py-12 md:py-24 px-6 md:px-20 border-t border-r">
        <div class="flex flex-wrap mb-10">
          <div class="w-full md:w-1/2 mb-6 md:mb-0">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="mb-10 text-5xl text-(--b-accent) font-heading">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="flex items-center mb-4">
                <svg class="mr-4" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6.77494 11.7247L17.9749 0.726318L19.9999 2.71486L6.77494 15.7263L-6.10352e-05 9.09784L2.04994 7.08475L6.77494 11.7247Z" fill="currentColor"></path>
                </svg>
                <span class="text-(--b-heading)">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <div class="w-full md:w-1/2">
            <div class="relative flex mx-auto md:-mt-20 h-24 md:h-52 w-24 md:w-52 justify-center items-center bg-no-repeat bg-contain">
              <p class="text-2xl text-(--b-heading) font-heading">{{ $data['extra_text_2'] }}</p>
            </div>
          </div>
          @endif
        </div>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center justify-center w-full py-4 px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
    <div class="w-full lg:w-1/2">
      <div class="py-12 md:py-24 px-6 md:px-20 border-t border-r">
        <div class="flex flex-wrap mb-12">
          <div class="w-full md:w-1/2 mb-6 md:mb-0">
            @if ($elements['note'] && filled($data['note']))
            <h2 class="mb-12 text-2xl text-(--b-heading) font-heading">{{ $data['note'] }}</h2>
            @endif
            @if ($elements['items_2'] && filled($data['items_2']))
            <ul>
              @foreach ($data['items_2'] as $item)
              <li class="flex items-center mb-4">
                <svg class="mr-4" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6.77494 11.7247L17.9749 0.726318L19.9999 2.71486L6.77494 15.7263L-6.10352e-05 9.09784L2.04994 7.08475L6.77494 11.7247Z" fill="currentColor"></path>
                </svg>
                <span class="text-(--b-heading)">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div class="w-full md:w-1/2 text-center">
            <p class="text-2xl text-(--b-heading) font-heading">{{ $data['extra_text_3'] }}</p>
          </div>
          @endif
        </div>
        @if ($elements['secondary_button'])
        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn inline-flex items-center justify-center w-full py-4 px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
        @endif
      </div>
    </div>
  </div>
</div>
