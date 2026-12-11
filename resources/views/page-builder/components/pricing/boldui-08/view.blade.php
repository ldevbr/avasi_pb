<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative max-w-xs mb-32 mx-auto text-center">
      <h2 class="text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap items-center">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3">
        <div class="pt-14 pb-20 px-10 border">
          <h3 class="text-2xl text-(--b-heading) font-heading">{{ $item['name'] }}</h3>
          <p class="mb-10 text-lg text-(--b-text) font-heading">{{ $item['price'] }}</p>
          <ul class="mb-14">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-4">
              <svg class="mr-4" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.77494 11.7247L17.9749 0.726318L19.9999 2.71486L6.77494 15.7263L-6.10352e-05 9.09784L2.04994 7.08475L6.77494 11.7247Z" fill="currentColor"></path>
              </svg>
              <span class="text-(--b-heading)">{{ $line }}</span>
            </li>
            @endforeach
            </ul>
          <x-pb::button :pb="$pb" :button="$item['button']" class="inline-flex py-4 items-center text-(--b-heading) hover:underline"><x-slot:after><svg width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0099 3.28373H-6.10352e-05V5.37603H12.0099V8.51449L15.9999 4.32988L12.0099 0.145264V3.28373Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3">
        <div class="pt-14 pb-20 px-10">
          <div class="flex items-center justify-between mb-10">
            <div class="w-1/2">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h3 class="text-5xl text-(--b-accent) font-heading">{{ $data['subtitle'] }}</h3>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-lg text-(--b-text) font-heading">{{ $data['extra_text'] }}</p>
              @endif
            </div>
            <div class="relative w-1/2">
            </div>
          </div>
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-14">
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
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center justify-center w-full py-4 md:px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
        </div>
      </div>
      </div>
  </div>
</div>
