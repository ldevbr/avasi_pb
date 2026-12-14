<div class="overflow-x-clip">
  <div>
    <div class="pb-container">
      <div class="flex flex-wrap lg:flex-nowrap items-center">
        <span class="hidden shrink-0 lg:flex items-center justify-center p-5 border-2 border-(--b-accent) hover:bg-(--b-heading)/10">
          <svg class="text-(--b-accent) w-6 h-6" viewbox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 24L14.115 21.885L5.745 13.5L24 13.5L24 10.5L5.745 10.5L14.13 2.13L12 -5.24537e-07L1.38281e-06 12L12 24Z"></path>
          </svg>
        </span>
        <div class="lg:hidden w-full text-center mb-10">
          <span class="mr-2 p-5 border-2 border-(--b-accent) hover:bg-(--b-heading)/10">
            <svg class="text-(--b-accent) w-6 h-6" viewbox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 24L14.115 21.885L5.745 13.5L24 13.5L24 10.5L5.745 10.5L14.13 2.13L12 -5.24537e-07L1.38281e-06 12L12 24Z"></path>
            </svg>
          </span>
          <span class="p-5 border-2 border-(--b-accent) hover:bg-(--b-heading)/10">
            <svg class="text-(--b-accent) w-6 h-6" viewbox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 24L9.885 21.885L18.255 13.5L5.90104e-07 13.5L4.5897e-07 10.5L18.255 10.5L9.87 2.13L12 -5.24537e-07L24 12L12 24Z"></path>
            </svg>
          </span>
        </div>
        <div class="max-w-xs sm:max-w-xl md:max-w-2xl lg:max-w-4xl mx-auto text-center">
            <div class="overflow-hidden">
                <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['items'] && filled($data['items']))
                    <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items'] as $item)
                    <div class="shrink-0 w-full p-5 snap-start">
                        <h2 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h2>
                        <p class="max-w-3xl mx-auto mb-8 text-(--b-heading)">{{ $item['text'] }}</p>
                    </div>
                    @endforeach
                    </div>
                    @endif
            </div>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto mb-20'])
          <div class="hidden md:flex justify-center items-center w-full text-center pb-10">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
