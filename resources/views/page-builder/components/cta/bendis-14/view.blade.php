<div class="overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap lg:flex-nowrap items-center">
        <span class="hidden shrink-0 lg:flex items-center justify-center p-6 border-2 border-(--b-accent) hover:bg-(--b-accent)/10">
          <svg class="text-(--b-accent) h-4 w-4" viewbox="0 0 12 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z"></path>
          </svg>
        </span>
        <div class="lg:hidden w-full text-center mb-10">
          <span class="mr-2 p-6 border-2 border-(--b-accent) hover:bg-(--b-accent)/10">
            <svg class="text-(--b-accent) h-4" viewbox="0 0 12 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z"></path>
            </svg>
          </span>
          <span class="p-6 border-2 border-(--b-accent) hover:bg-(--b-accent)/10">
            <svg class="text-(--b-accent) h-4" viewbox="0 0 12 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z"></path>
            </svg>
          </span>
        </div>
        <div class="max-w-xs sm:max-w-xl md:max-w-2xl lg:max-w-4xl mx-auto text-center">
          <div class="overflow-hidden">
            <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-accent)">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-accent)">{{ $data['extra_text'] }}</h2>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-accent)">{{ $data['extra_text_3'] }}</h2>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-accent)">{{ $data['extra_text_5'] }}</h2>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="max-w-3xl mx-auto mb-8 text-lg text-(--b-text)">{{ $data['extra_text_6'] }}</p>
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
