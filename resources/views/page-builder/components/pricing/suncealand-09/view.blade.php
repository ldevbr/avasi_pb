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
          <h1 class="text-7xl xl:text-8xl font-heading font-semibold text-(--b-heading)">{{ $data['title'] }}</h1>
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
    @foreach ($data['plans'] as $item)
    <div class="max-w-md mx-auto lg:max-w-none relative pt-10 pb-12 pl-10 pr-14 mb-2 bg-(--b-surface) rounded-4xl">
      <div class="flex flex-wrap justify-between -mx-4">
        <div class="w-full lg:w-2/6 xl:w-auto px-4 mb-8 lg:mb-0">
          <div>
            <h3 class="font-heading text-4xl font-semibold mb-2 text-(--b-heading)">{{ $item['name'] }}</h3>
            <span class="block text-lg">{{ $item['text'] }}</span>
          </div>
        </div>
        <div class="w-full lg:w-2/6 xl:w-2/5 px-4 mb-8 lg:mb-0">
          <div>
            <span class="block text-sm font-medium mb-4">{{ $item['extra_text'] }}</span>
            <div class="flex flex-wrap -mx-2 -mb-2">
              @foreach ($pb->lines($item['features']) as $line)
              <div class="w-full xl:w-1/2 px-2 mb-2">
                <div class="flex items-center">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                  <span class="ml-5 text-sm">{{ $line }}</span>
                </div>
              </div>
              @endforeach
              </div>
          </div>
        </div>
        <div class="w-full lg:w-2/6 xl:w-auto px-4 self-center">
          <div class="flex flex-wrap lg:pl-12 xl:pl-24 items-center justify-end">
            <div class="w-full xl:w-auto mb-8 xl:mb-0 xl:mr-14">
              <div class="flex justify-center xl:justify-end items-center">{{ $item['price'] }}</div>
            </div>
            <div class="w-full xl:w-auto">
              <span class="group relative inline-block h-16 w-full xl:w-40 bg-(--b-heading) rounded-sm text-(--b-background)">
                <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                  <div class="flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20 rounded-sm">
                    <span class="text-base font-semibold uppercase">{{ $item['extra_text_2'] }}</span>
                  </div>
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach
    </div>
</div>
