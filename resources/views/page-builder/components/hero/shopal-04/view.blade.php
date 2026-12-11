<div class="p-6 overflow-x-clip">
  <div class="relative px-4 sm:px-8 rounded-md shadow-sm overflow-hidden">
    <div class="container px-4 mx-auto relative">
      <div class="flex flex-wrap -mx-4 items-center justify-center md:justify-between">
        <div class="w-auto px-4 order-last md:order-first">
          <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
            <svg width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M20 0C8.96 0 0 8.96 0 20C0 31.04 8.96 40 20 40C31.04 40 40 31.04 40 20C40 8.96 31.04 0 20 0ZM27 21.5H16.62L20.06 24.94C20.64 25.52 20.64 26.48 20.06 27.06C19.76 27.36 19.38 27.5 19 27.5C18.62 27.5 18.24 27.36 17.94 27.06L11.94 21.06C11.36 20.48 11.36 19.52 11.94 18.94L17.94 12.94C18.52 12.36 19.48 12.36 20.06 12.94C20.64 13.52 20.64 14.48 20.06 15.06L16.62 18.5H27C27.82 18.5 28.5 19.18 28.5 20C28.5 20.82 27.82 21.5 27 21.5Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
        <div class="w-full md:w-2/3 lg:w-1/2 px-4 mb-24 md:mb-0">
          <div class="max-w-lg md:max-w-xl mx-auto text-center">
            <div class="overflow-hidden">
                <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-3 snap-start">
                        <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="max-w-md mx-auto text-lg font-bold text-(--b-heading) mb-12">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black text-(--b-heading) mb-6">{{ $data['extra_text'] }}</h1>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="max-w-md mx-auto text-lg font-bold text-(--b-heading) mb-12">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-3 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h1 class="font-heading text-3xl sm:text-4xl 2xl:text-5xl font-black text-(--b-heading) mb-6">{{ $data['extra_text_3'] }}</h1>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="max-w-md mx-auto text-lg font-bold text-(--b-heading) mb-12">{{ $data['extra_text_4'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="sm:flex items-center justify-center">
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="group relative inline-block h-12 w-full sm:w-48 mb-2 sm:mb-0 sm:mr-6 bg-(--b-background) rounded-md">
                <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                  <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-md">
                    <span class="text-base font-black text-(--b-button-text)">{{ $data['extra_text_5'] }}</span>
                  </div>
                </div>
              </span>
              @endif
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="group relative inline-block h-12 w-full sm:w-36 bg-(--b-background) rounded-md">
                <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                  <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-md">
                    <span class="text-base font-black text-(--b-button-text)">{{ $data['extra_text_6'] }}</span>
                  </div>
                </div>
              </span>
              @endif
            </div>
          </div>
        </div>
        <div class="w-auto px-4 order-last md:order-none">
          <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
            <svg width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M20 0C31.04 0 40 8.96 40 20C40 31.04 31.04 40 20 40C8.96 40 0 31.04 0 20C0 8.96 8.96 0 20 0ZM13 21.5H23.38L19.94 24.94C19.36 25.52 19.36 26.48 19.94 27.06C20.24 27.36 20.62 27.5 21 27.5C21.38 27.5 21.76 27.36 22.06 27.06L28.06 21.06C28.64 20.48 28.64 19.52 28.06 18.94L22.06 12.94C21.48 12.36 20.52 12.36 19.94 12.94C19.36 13.52 19.36 14.48 19.94 15.06L23.38 18.5H13C12.18 18.5 11.5 19.18 11.5 20C11.5 20.82 12.18 21.5 13 21.5Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
