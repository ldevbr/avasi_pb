<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap justify-between items-center -mx-4 mb-16">
      <div class="w-full lg:w-auto max-w-md px-4 mb-8 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mt-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
      </div>
      <div class="w-full lg:w-auto px-4">
        <div class="flex flex-wrap items-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-4 md:mb-0 md:mr-8 py-3 px-4 font-bold text-xs text-center uppercase font-heading transform'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-3 px-4 font-bold text-xs text-center uppercase font-heading border'])
            @endif
        </div>
      </div>
    </div>
    <div class="flex flex-wrap items-center">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3">
        <div class="py-14 px-10 border lg:border-r-0">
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
          <x-pb::button :pb="$pb" :button="$item['button']" class="inline-flex items-center py-4 text-(--b-heading) hover:underline"><x-slot:after><svg class="text-(--b-accent)" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0099 3.28373H-6.10352e-05V5.37603H12.0099V8.51449L15.9999 4.32988L12.0099 0.145264V3.28373Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3">
        <div class="py-20 px-10 border">
          <div class="flex items-center justify-between mb-10">
            <div>
              @if ($elements['note'] && filled($data['note']))
              <h3 class="text-5xl text-(--b-accent) font-heading">{{ $data['note'] }}</h3>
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
          @if ($elements['link'])
          <x-pb::button :pb="$pb" :button="$data['link']" class="pb-btn inline-flex items-center justify-center w-full py-4 md:px-6 transform"><x-slot:before><svg class="text-(--b-background) mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          @endif
        </div>
      </div>
      </div>
  </div>
</div>
