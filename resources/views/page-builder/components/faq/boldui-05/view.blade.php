<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap">
      <div class="w-full md:w-1/2">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="border">
          <div class="relative flex items-center justify-center h-52 bg-cover bg-no-repeat bg-center">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <h2 class="pb-eyebrow relative text-(--b-heading)">{{ $data['badge'] }}</h2>
          </div>
        </div>
        @endif
        <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<ul>
          @foreach ($data['questions'] as $item)
          <li>
            <div class="block p-10 border text-(--b-text) hover:text-(--b-text)">
              <div class="flex justify-between">
                <h1 class="pb-heading text-left text-(--b-heading)">{{ $item['question'] }}</h1>
                <span class="inline-block transform text-(--b-accent)">
                  <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
              <div class="duration-500">
                  <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $item['answer'] }}</p>
              </div>
            </div>
          </li>
          @endforeach
          </ul>
      </div>
      <div class="w-full md:w-1/2">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="border">
          <div class="relative flex items-center justify-center h-52 bg-cover bg-no-repeat bg-center">
            @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
            <img src="{{ $background2Url }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
            @endif
            <h2 class="pb-lead relative text-(--b-heading) uppercase">{{ $data['subtitle'] }}</h2>
          </div>
        </div>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <ul>
            @foreach ($data['items'] as $item)
            <li>
              <div class="block p-10 border text-(--b-text) hover:text-(--b-text)">
                <div class="flex justify-between">
                  <h1 class="pb-heading text-left text-(--b-heading)">{{ $item['title'] }}</h1>
                  <span class="inline-block transform text-(--b-accent)">
                    <svg width="25" height="25" viewbox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                <div class="duration-500">
                    <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $item['text'] }}</p>
                </div>
              </div>
            </li>
            @endforeach
            </ul>
        @endif
      </div>
    </div>
  </div>
</div>
