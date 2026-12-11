<div class="overflow-x-clip">
  <div class="bg-cover relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="container px-4 mx-auto relative">
      <div class="flex flex-wrap items-center -mx-4 pb-24 sm:pb-34">
        <div class="w-full lg:w-1/2 px-4 mb-6 lg:mb-0">
          <div class="max-w-md lg:max-w-none">
            @if ($elements['badge'] && filled($data['badge']))
            <div class="text-sm mb-2 font-semibold text-(--b-heading) uppercase">{{ $data['badge'] }}</div>
            @endif
            <h1 class="font-heading text-4xl lg:text-5xl text-(--b-heading)">{{ $data['title'] }}</h1>
          </div>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-full lg:w-1/2 xl:w-auto ml-auto px-4">
          <div class="max-w-lg">
            <p class="text-lg leading-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
          </div>
        </div>
        @endif
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="relative py-12">
      <div class="relative container px-4 mx-auto">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['items'] as $item)
          <div class="w-full md:w-1/3 px-4 mb-6 md:mb-0">
            <div class="flex max-w-xxs sm:max-w-sm mx-auto">
              <div class="shrink-0 flex items-center justify-center w-14 lg:w-16 h-14 lg:h-16 mr-4 lg:mr-8 rounded-md text-(--b-accent) bg-(--b-heading)/10">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9976 20.7529C16.5294 20.7529 20.6745 17.4945 23.0082 12.063C20.6745 6.63142 16.5294 3.37297 11.9976 3.37297H12.0023C7.47051 3.37297 3.32545 6.63142 0.991699 12.063C3.32545 17.4945 7.47051 20.7529 12.0023 20.7529H11.9976Z" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M15.7622 12.0632C15.7622 14.1411 14.077 15.825 11.9992 15.825C9.92127 15.825 8.2373 14.1411 8.2373 12.0632C8.2373 9.98412 9.92127 8.30016 11.9992 8.30016C14.077 8.30016 15.7622 9.98412 15.7622 12.0632Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
              <div>
                <h4 class="text-lg font-heading text-(--b-heading) mb-2">{{ $item['title'] }}</h4>
                <p class="text-(--b-heading)">{{ $item['text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
    @endif
  </div>
</div>
