<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20">
      <div class="inline-flex items-center px-5 py-2 bg-(--b-surface) rounded-full mb-10">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="pb-title text-(--b-heading) mb-20">{{ $data['title'] }}</h1>
      <div class="text-center">
        <div class="inline-flex items-center">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead">{{ $data['subtitle'] }}</span>
          @endif
          <div class="flex p-2 mx-6 items-center bg-(--b-surface) rounded-full">
            <span class="inline-block w-8 h-8 bg-(--b-accent) rounded-full"></span>
            <span class="inline-block w-8 h-8 rounded-full"></span>
          </div>
          <div class="flex items-start">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-(--b-heading)">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-sm inline-block ml-2 -mt-1 py-1 px-2 text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['extra_text_2'] }}</span>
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
            <div class="pb-card h-full px-10 pt-12 pb-18 bg-(--b-heading) text-(--b-background)">
              <h3 class="pb-heading mb-2 text-(--b-background)">{{ $item['name'] }}</h3>
              <span class="block mb-20">{{ $item['text'] }}</span>
              <div class="px-10 mb-20 text-center">
                <div class="pb-price flex mb-8 justify-center items-center text-(--b-background)">{{ $item['price'] }}</div>
                <div class="mb-24">
                  <span class="text-sm block">{{ $item['period'] }}</span>
                  <span class="text-sm block">{{ $item['extra_text'] }}</span>
                </div>
                <div class="pb-card group relative inline-block h-16 w-full bg-(--b-surface)">
                  <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                    <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
                      <span class="uppercase">{{ $item['extra_text_2'] }}</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="flex items-center">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                <span class="text-sm ml-5">{{ $item['extra_text_3'] }}</span>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full lg:w-1/2 xl:w-1/4">
          <div class="h-full xl:py-8">
            <div class="pb-card h-full px-10 pt-12 pb-18 bg-(--b-heading) text-(--b-background)">
              <h3 class="pb-heading mb-2 text-(--b-background)">{{ $item['title'] }}</h3>
              <span class="block mb-20">{{ $item['text'] }}</span>
              <div class="px-10 mb-20 text-center">
                <div class="flex mb-8 justify-center items-center">{{ $item['extra_text'] }}</div>
                <div class="mb-24">
                  <span class="text-sm block">{{ $item['extra_text_2'] }}</span>
                  <span class="text-sm block">{{ $item['extra_text_3'] }}</span>
                </div>
                <div class="pb-card group relative inline-block h-16 w-full bg-(--b-surface)">
                  <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                    <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
                      <span class="uppercase">{{ $item['extra_text_4'] }}</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="flex mb-2 items-center">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                <span class="text-sm ml-5">{{ $item['extra_text_5'] }}</span>
              </div>
              <div class="flex items-center">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" fill="white"></rect><rect x="20.375" y="9" width="2" height="14.67" rx="1" transform="rotate(45 20.375 9)" fill="currentColor"></rect><rect x="5.62891" y="15.0432" width="2" height="7.57417" rx="1" transform="rotate(-45 5.62891 15.0432)" fill="currentColor"></rect><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect></svg>
                <span class="text-sm ml-5">{{ $item['extra_text_6'] }}</span>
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
