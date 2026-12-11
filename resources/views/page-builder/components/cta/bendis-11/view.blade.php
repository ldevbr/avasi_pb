<div class="overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap lg:flex-nowrap items-center">
        <span class="hidden shrink-0 lg:flex items-center justify-center p-5 border-2 border-(--b-accent) hover:bg-(--b-accent)">
          <svg class="text-(--b-accent) w-6 h-6" viewbox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 24L14.115 21.885L5.745 13.5L24 13.5L24 10.5L5.745 10.5L14.13 2.13L12 -5.24537e-07L1.38281e-06 12L12 24Z"></path>
          </svg>
        </span>
        <div class="lg:hidden w-full text-center mb-10">
          <span class="mr-2 p-5 border-2 border-(--b-accent) hover:bg-(--b-accent)">
            <svg class="text-(--b-accent) w-6 h-6" viewbox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 24L14.115 21.885L5.745 13.5L24 13.5L24 10.5L5.745 10.5L14.13 2.13L12 -5.24537e-07L1.38281e-06 12L12 24Z"></path>
            </svg>
          </span>
          <span class="p-5 border-2 border-(--b-accent) hover:bg-(--b-accent)">
            <svg class="text-(--b-accent) w-6 h-6" viewbox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 24L9.885 21.885L18.255 13.5L5.90104e-07 13.5L4.5897e-07 10.5L18.255 10.5L9.87 2.13L12 -5.24537e-07L24 12L12 24Z"></path>
            </svg>
          </span>
        </div>
        <div class="max-w-xs sm:max-w-xl md:max-w-2xl lg:max-w-4xl mx-auto text-center">
            <div class="overflow-hidden">
                <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-5 snap-start">
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-heading)">{{ $data['extra_text_6'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-20 py-5 px-8 text-sm font-bold uppercase'])
          <div class="hidden md:flex justify-center items-center w-full text-center pb-10">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
