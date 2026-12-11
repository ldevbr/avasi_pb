<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap">
      <div class="w-full md:w-1/2">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="border">
          <div class="relative flex items-center justify-center h-52 bg-cover bg-no-repeat bg-center">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <h2 class="relative text-2xl text-(--b-heading) uppercase font-heading">{{ $data['badge'] }}</h2>
          </div>
        </div>
        @endif
        <ul>
          <li>
            <span class="block p-10 border text-(--b-text) hover:text-(--b-text)">
              <div class="flex justify-between">
                <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
                <span class="inline-block transform text-(--b-accent)">
                  <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <div class="overflow-hidden h-0 duration-500">
                  <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['subtitle'] }}</p>
              </div>
              @endif
            </span>
          </li>
          <li>
            <span class="block p-10 border text-(--b-text) hover:text-(--b-text)">
                <div class="flex justify-between">
                  @if ($elements['extra_text'] && filled($data['extra_text']))
                  <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h1>
                  @endif
                  <span class="inline-block transform text-(--b-accent)">
                    <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                </div>
                @endif
              </span>
          </li>
          <li>
            <span class="block p-10 border text-(--b-text) hover:text-(--b-text)">
                <div class="flex justify-between">
                  @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                  <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h1>
                  @endif
                  <span class="inline-block transform text-(--b-accent)">
                    <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_4'] }}</p>
                </div>
                @endif
              </span>
          </li>
          <li>
            <span class="block p-10 border text-(--b-text) hover:text-(--b-text)">
                <div class="flex justify-between">
                  @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                  <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h1>
                  @endif
                  <span class="inline-block transform text-(--b-accent)">
                    <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                </div>
                @endif
              </span>
          </li>
        </ul>
      </div>
      <div class="w-full md:w-1/2">
        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
        <div class="border">
          <div class="relative flex items-center justify-center h-52 bg-cover bg-no-repeat bg-center">
            @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
            <img src="{{ $background2Url }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <h2 class="relative text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text_7'] }}</h2>
          </div>
        </div>
        @endif
        <ul>
            @foreach ($data['questions'] as $item)
            <li>
              <span class="block p-10 border text-(--b-text) hover:text-(--b-text)">
                <div class="flex justify-between">
                  <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $item['question'] }}</h1>
                  <span class="inline-block transform text-(--b-accent)">
                    <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                <div class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $item['answer'] }}</p>
                </div>
              </span>
            </li>
            @endforeach
            </ul>
      </div>
    </div>
  </div>
</div>
