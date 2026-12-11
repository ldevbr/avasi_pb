<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative max-w-xs mb-32 mx-auto text-center">
      <h2 class="text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
    </div>
    <div>
      @foreach ($data['plans'] as $item)
      <div class="md:mx-8 px-8 md:px-16 py-8 border">
        <div class="flex flex-wrap items-center -mx-4">
          <div class="w-full md:w-1/3 lg:w-2/5 px-4 mb-8 md:mb-0">
            <h3 class="mb-1 text-2xl text-(--b-heading) font-heading">{{ $item['name'] }}</h3>
            <p class="text-lg text-(--b-text) font-heading">{{ $item['price'] }}</p>
          </div>
          <div class="w-full md:w-1/3 lg:w-2/5 px-4 mb-8 md:mb-0">
            <ul>
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-4">
                <svg class="mr-4" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6.77494 11.7247L17.9749 0.726318L19.9999 2.71486L6.77494 15.7263L-6.10352e-05 9.09784L2.04994 7.08475L6.77494 11.7247Z" fill="currentColor"></path>
                </svg>
                <span class="text-(--b-heading)">{{ $line }}</span>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="w-full md:w-1/3 lg:w-1/5 px-4">
            <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn inline-flex w-full md:w-auto items-center justify-center py-4 px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          </div>
        </div>
      </div>
      @endforeach
      <div class="relative px-8 sm:px-16 md:px-24 py-8 border bg-cover bg-no-repeat bg-left">
        <div class="flex flex-wrap items-center -mx-4">
          <div class="w-full md:w-1/3 lg:w-2/5 px-4 mb-8 md:mb-0">
            <div class="flex items-center">
              <div class="mr-10">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <h3 class="mb-1 text-2xl text-(--b-accent) font-heading">{{ $data['subtitle'] }}</h3>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="text-lg text-(--b-text) font-heading">{{ $data['extra_text'] }}</p>
                @endif
              </div>
            </div>
          </div>
          @if ($elements['items'] && filled($data['items']))
          <div class="w-full md:w-1/3 lg:w-2/5 px-4 mb-8 md:mb-0">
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
          </div>
          @endif
          <div class="w-full md:w-1/3 lg:w-1/5 px-4">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex w-full md:w-auto items-center justify-center py-4 px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          </div>
        </div>
      </div>
      </div>
  </div>
</div>
