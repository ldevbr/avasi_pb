<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-end -mx-4 mb-16 lg:mb-32">
      <div class="w-full xl:w-1/2 px-4 mb-20 xl:mb-0">
        <div>
          <div class="inline-flex items-center px-5 py-2 bg-(--b-surface) rounded-full mb-10">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="text-6xl sm:text-7xl xl:text-8xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      </div>
      <div class="w-full xl:w-1/2 px-4 text-center xl:text-right">
        <div class="inline-flex items-center">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="text-lg font-medium">{{ $data['subtitle'] }}</span>
          @endif
          <div class="flex p-2 mx-2 sm:mx-6 items-center bg-(--b-surface) rounded-full">
            <span class="inline-block w-6 sm:w-8 h-6 sm:h-8 rounded-full bg-(--b-background) shadow-sm"></span>
            <span class="inline-block w-6 sm:w-8 h-6 sm:h-8 rounded-full"></span>
          </div>
          <div class="flex items-start">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-lg">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="inline-block ml-2 -mt-1 py-1 px-2 text-2xs font-medium text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
    <div class="max-w-xl lg:max-w-6xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="px-10 py-12 bg-(--b-surface) rounded-4xl">
            <div class="flex flex-wrap -mx-2 mb-12">
              <div class="w-full sm:w-1/2 px-2 mb-4 sm:mb-0">
                <div>
                  <h3 class="font-heading text-4xl font-semibold mb-2 text-(--b-heading)">{{ $item['name'] }}</h3>
                  <span class="block text-lg">{{ $item['text'] }}</span>
                </div>
              </div>
              <div class="w-full sm:w-1/2 px-2 text-right">
                <div>
                  <div class="flex mb-5 justify-end items-center">{{ $item['price'] }}</div>
                  <div>
                    <span class="block text-sm">{{ $item['period'] }}</span>
                    <span class="block text-sm">{{ $item['extra_text'] }}</span>
                  </div>
                </div>
              </div>
            </div>
            <span class="block text-sm font-medium mb-4">{{ $item['extra_text_2'] }}</span>
            <div class="flex flex-wrap -mx-2 mb-20">
              <div class="w-full sm:w-1/2 px-2 mb-2 sm:mb-0">
                <div class="flex mb-2 items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $item['extra_text_3'] }}</span>
                </div>
                <div class="flex mb-2 items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $item['extra_text_4'] }}</span>
                </div>
                <div class="flex mb-2 items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $item['extra_text_5'] }}</span>
                </div>
                <div class="flex items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $item['extra_text_6'] }}</span>
                </div>
              </div>
              <div class="w-full sm:w-1/2 px-2">
                <div class="flex mb-2 items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $item['extra_text_7'] }}</span>
                </div>
                <div class="flex items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $item['extra_text_8'] }}</span>
                </div>
              </div>
            </div>
            <span class="group relative inline-block h-16 mb-8 w-full bg-(--b-heading) rounded-sm text-(--b-background)">
              <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                  <span class="text-base font-semibold uppercase">{{ $item['extra_text_9'] }}</span>
                </div>
              </div>
            </span>
            <div class="text-center">
              <x-pb::button :pb="$pb" :button="$item['button']" class="group inline-flex items-center font-base font-semibold"><x-slot:after><div class="relative transition duration-500 animate-pulse"><svg width="7" height="12" viewbox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path></svg><div class="absolute top-0 right-0 -mr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500"><svg width="7" height="12" viewbox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path></svg></div><div class="absolute top-0 right-0 -mr-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500"><svg width="7" height="12" viewbox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path></svg></div></div></x-slot:after></x-pb::button>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
