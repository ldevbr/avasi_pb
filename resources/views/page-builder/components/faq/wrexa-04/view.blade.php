<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto mb-24 md:mb-40">
    <div class="flex items-center mb-32">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="max-w-2xl mx-auto text-center">
      <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl text-(--b-heading) mb-16">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-heading) mb-2">{{ $data['subtitle'] }}</p>
      @endif
      <span class="inline-block">
        <svg width="17" height="20" viewbox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M17 11.2782L15.4966 9.73549L9.5625 15.8244L9.5625 -3.25103e-07L7.4375 -4.1799e-07L7.4375 15.8244L1.50344 9.73549L-4.92984e-07 11.2782L8.5 20L17 11.2782Z" fill="white"></path>
        </svg>
      </span>
    </div>
  </div>
  <div class="flex items-start relative mb-20">
    @foreach ($data['questions'] as $item)
    <div class="hidden 3xl:block -ml-80 -mt-32 shrink-0 max-w-lg py-14 pl-12 pr-20 mr-6 border border-(--b-text)/20 rounded-sm">
      <h4 class="font-heading text-3xl text-(--b-heading) mb-16">{{ $item['question'] }}</h4>
      <p class="text-(--b-text)">{{ $item['answer'] }}</p>
    </div>
    @endforeach
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap md:flex-nowrap justify-center">
        <div class="hidden md:block self-center px-4">
          <span class="inline-block">
            <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 18L1 10L9 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full snap-start">
                  <div class="inline-flex justify-center w-full">
                    <div class="xl:shrink-0 max-w-lg py-14 px-8 xl:pl-12 xl:pr-20 xl:mt-24 xl:mr-6 border border-(--b-text)/20 rounded-sm">
                      <h4 class="font-heading text-3xl text-(--b-heading) mb-16">{{ $item['title'] }}</h4>
                      <p class="text-(--b-text)">{{ $item['text'] }}</p>
                    </div>
                    <div class="hidden xl:block shrink-0 self-start max-w-lg py-14 pl-12 pr-20 border border-(--b-text)/20 rounded-sm">
                      <h4 class="font-heading text-3xl text-(--b-heading) mb-16">{{ $item['extra_text'] }}</h4>
                      <p class="text-(--b-text)">{{ $item['extra_text_2'] }}</p>
                    </div>
                  </div>
                </div>
                @endforeach
                @endif
                @if ($elements['items_2'] && filled($data['items_2']))
                <div class="shrink-0 w-full snap-start">
                  <div class="inline-flex justify-center w-full">
                    <div class="inline-flex justify-center w-full whitespace-normal">
                        @foreach ($data['items_2'] as $item)
                        <div class="xl:shrink-0 max-w-lg py-14 px-8 xl:pl-12 xl:pr-20 xl:mt-24 xl:mr-6 border border-(--b-text)/20 rounded-sm">
                          <h4 class="font-heading text-3xl text-(--b-heading) mb-16">{{ $item['title'] }}</h4>
                          <p class="text-(--b-text)">{{ $item['text'] }}</p>
                        </div>
                        @endforeach
                        </div>
                  </div>
                </div>
                @endif
            </div>
        </div>
        <div class="hidden md:block self-center px-4">
          <span class="inline-block">
            <svg width="12" height="20" viewbox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 2L11 10L2 18" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        <div class="w-full px-4 mt-16 text-center md:hidden">
          <span class="inline-block mr-4">
            <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 18L1 10L9 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="inline-block">
            <svg width="12" height="20" viewbox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 2L11 10L2 18" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
    </div>
    </div>
  <div class="container px-4 mx-auto text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-7 py-4 text-center font-medium'])</div>
</div>
