<div class="relative overflow-x-clip">
  <div class="pb-container relative h-full">
    <div class="relative flex flex-wrap items-center justify-center -mx-4">
      <div class="relative w-full md:w-auto lg:w-1/5 px-4">
        <div class="max-w-max mx-auto lg:mx-0">
          <span class="inline-flex lg:flex items-center justify-center mb-4 w-12 h-12 bg-(--b-accent)/10 hover:bg-(--b-accent)/10 rounded-full">
            <svg width="13" height="19" viewbox="0 0 13 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.74805 9.30018L6.74805 18.2502" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M11.75 9.30017L6.749 1.36317L1.748 9.30017L11.75 9.30017Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="inline-flex lg:flex items-center justify-center w-12 h-12 bg-(--b-accent)/10 hover:bg-(--b-accent)/10 rounded-full">
            <svg width="13" height="19" viewbox="0 0 13 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.25195 9.69982V0.749817" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M1.25 9.69983L6.251 17.6368L11.252 9.69983H1.25Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
      <div class="relative z-10 w-full md:w-auto lg:w-3/5 px-4">
        <div class="mx-auto text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <div class="overflow-hidden">
            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
                @if ($elements['items'] && filled($data['items']))
                <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['items'] as $item)
                <div class="shrink-0 w-full p-5 snap-start">
                    <h2 class="pb-heading mt-8 mb-6 lg:mb-10 text-(--b-heading)">{{ $item['title'] }}</h2>
                    <p class="mb-8 lg:mb-12 text-(--b-text)">{{ $item['text'] }}</p>
                </div>
                @endforeach
                </div>
                @endif
          </div>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
      </div>
      <div class="relative z-10 w-full md:w-auto lg:w-1/5 px-4">
        <div class="hidden lg:block max-w-max ml-auto">
        </div>
      </div>
    </div>
  </div>
</div>
