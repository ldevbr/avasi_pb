<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-20">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="flex flex-wrap items-center justify-center mb-20">
      <span class="inline-block px-4">
        <svg width="11" height="20" viewbox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 18L1 10L9 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </span>
        <div class="w-full md:w-5/6 xl:w-2/3 mx-auto text-center order-first md:order-none mb-20 md:mb-0">
            <div class="overflow-hidden">
              <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full snap-start">
                    <div class="max-w-max mx-auto border-b border-(--b-text)/20 mb-20">
                      <h4 class="text-center font-heading text-3xl sm:text-4xl text-(--b-heading)">{{ $data['title'] }}</h4>
                    </div>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="font-heading leading-relaxed text-3xl sm:text-4xl md:text-5xl">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full snap-start">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <div class="max-w-max mx-auto border-b border-(--b-text)/20 mb-20">
                      <h4 class="text-center font-heading text-3xl sm:text-4xl text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
                    </div>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <p class="font-heading leading-relaxed text-3xl sm:text-4xl md:text-5xl">{{ $data['extra_text_3'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full snap-start">
                  @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                  <div class="max-w-max mx-auto border-b border-(--b-text)/20 mb-20">
                    <h4 class="text-center font-heading text-3xl sm:text-4xl text-(--b-heading)">{{ $data['extra_text_4'] }}</h4>
                  </div>
                  @endif
                  @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                  <p class="font-heading leading-relaxed text-3xl sm:text-4xl md:text-5xl">{{ $data['extra_text_5'] }}</p>
                  @endif
                </div>
              </div>
            </div>
        </div>
        <span class="inline-block px-4">
        <svg width="12" height="20" viewbox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2 2L11 10L2 18" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </span>
    </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])</div>
  </div>
</div>
