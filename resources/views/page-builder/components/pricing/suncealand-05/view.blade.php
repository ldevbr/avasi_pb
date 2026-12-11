<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20">
      <div class="inline-flex items-center px-5 py-2 bg-(--b-surface) rounded-full mb-10">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="uppercase text-sm text-(--b-heading) font-medium tracking-tight">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="text-7xl xl:text-8xl font-heading font-semibold text-(--b-heading) mb-20">{{ $data['title'] }}</h1>
      <div class="text-center">
        <div class="inline-flex items-center">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="text-lg font-medium">{{ $data['subtitle'] }}</span>
          @endif
          <div class="flex p-2 mx-6 items-center bg-(--b-surface) rounded-full">
            <span class="inline-block w-8 h-8 bg-(--b-accent) rounded-full"></span>
            <span class="inline-block w-8 h-8 rounded-full"></span>
          </div>
          <div class="flex items-start">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-lg text-(--b-heading)">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="inline-block ml-2 -mt-1 py-1 px-2 text-2xs font-medium text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
    <div class="max-w-md lg:max-w-2xl mx-auto xl:max-w-none">
      <div class="flex flex-wrap">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/2 xl:w-1/4">
          <div class="h-full xl:py-8">
            <div class="h-full px-10 pt-12 pb-18 bg-(--b-heading) rounded-t-3xl lg:rounded-t-none lg:rounded-l-3xl text-(--b-background)">
              <h3 class="font-heading text-4xl font-semibold mb-2 text-(--b-heading)">{{ $item['name'] }}</h3>
              <span class="block text-lg mb-20">{{ $item['text'] }}</span>
              <div class="px-10 mb-20 text-center">
                <div class="flex mb-8 justify-center items-center">{{ $item['price'] }}</div>
                <div class="mb-24">
                  <span class="block text-sm">{{ $item['period'] }}</span>
                  <span class="block text-sm">{{ $item['extra_text'] }}</span>
                </div>
                <span class="group relative inline-block h-16 w-full bg-(--b-surface) rounded-sm">
                  <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                    <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                      <span class="text-base font-semibold uppercase">{{ $item['extra_text_2'] }}</span>
                    </div>
                  </div>
                </span>
              </div>
              <div class="flex items-center">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                <span class="ml-5 text-sm">{{ $item['extra_text_3'] }}</span>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full lg:w-1/2 xl:w-1/4">
          <div class="h-full xl:py-8">
            <div class="h-full px-10 pt-12 pb-18 bg-(--b-heading) lg:rounded-r-3xl xl:rounded-r-none text-(--b-background)">
              <h3 class="font-heading text-4xl font-semibold mb-2 text-(--b-heading)">{{ $item['title'] }}</h3>
              <span class="block text-lg mb-20">{{ $item['text'] }}</span>
              <div class="px-10 mb-20 text-center">
                <div class="flex mb-8 justify-center items-center">{{ $item['extra_text'] }}</div>
                <div class="mb-24">
                  <span class="block text-sm">{{ $item['extra_text_2'] }}</span>
                  <span class="block text-sm">{{ $item['extra_text_3'] }}</span>
                </div>
                <span class="group relative inline-block h-16 w-full bg-(--b-surface) rounded-sm">
                  <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                    <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                      <span class="text-base font-semibold uppercase">{{ $item['extra_text_4'] }}</span>
                    </div>
                  </div>
                </span>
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
          </div>
        </div>
        @endforeach
        @endif
        </div>
    </div>
  </div>
</div>
