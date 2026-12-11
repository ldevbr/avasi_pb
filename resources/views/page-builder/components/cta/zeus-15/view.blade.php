<div class="overflow-x-clip">
  <div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-center">
        <span class="hidden lg:flex items-center justify-center w-14 h-14 rounded-full border hover:bg-(--b-surface)">
          <svg width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.3 6.25128L18.25 6.25128" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30078 1.25031L1.36378 6.25131L9.30078 11.2523L9.30078 1.25031Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        <div class="lg:hidden w-full text-center mb-10">
          <span class="w-12 h-12 mr-2 p-2 rounded-full border hover:bg-(--b-surface)">
            <svg class="mx-auto" width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.3 6.25128L18.25 6.25128" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30078 1.25031L1.36378 6.25131L9.30078 11.2523L9.30078 1.25031Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="w-12 h-12 p-2 rounded-full border hover:bg-(--b-surface)">
            <svg class="mx-auto" width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.7 6.74872L0.75 6.74872" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69922 11.7497L17.6362 6.74869L9.69922 1.74769V11.7497Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        <div class="overflow-hidden mx-auto">
            <div class="max-w-2xl mb-16 mx-auto text-center">
                @if ($elements['badge'] && filled($data['badge']))
                <span class="text-xs text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
                @endif
                <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-5 snap-start">
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="mb-6 lg:mb-12 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="mb-6 lg:mb-12 text-lg text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="mb-6 lg:mb-12 text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="mb-6 lg:mb-12 text-lg text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading text-(--b-heading)">{{ $data['extra_text_7'] }}</h2>
                        @endif
                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                        <p class="mb-6 lg:mb-12 text-lg text-(--b-text)">{{ $data['extra_text_8'] }}</p>
                        @endif
                    </div>
                </div>
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-14 py-4 text-sm font-medium leading-normal'])
            </div>
        </div>
        <span class="hidden lg:flex items-center justify-center w-14 h-14 rounded-full border hover:bg-(--b-surface)">
          <svg width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.7 6.74872L0.75 6.74872" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69922 11.7497L17.6362 6.74869L9.69922 1.74769V11.7497Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
        <div class="hidden md:block w-full text-center pb-10">
        </div>
      </div>
    </div>
  </div>
</div>
