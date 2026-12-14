<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container">
      <div class="flex items-center justify-center xl:justify-between -mx-4 mb-24">
        <div class="hidden md:block">
          <span class="inline-block p-1">
            <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937445 8L7.99906 16Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="w-auto px-4">
                      <div class="max-w-2xl xl:max-w-3xl mx-auto text-center">
                        <h1 class="pb-display mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="pb-lead max-w-md mx-auto mb-10">{{ $data['subtitle'] }}</p>
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <div class="pb-card group relative inline-block h-16 w-full sm:w-52 bg-(--b-heading) text-(--b-background)">
                          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20">
                              <span class="uppercase">{{ $data['extra_text'] }}</span>
                            </div>
                          </div>
                        </div>
                        @endif
                      </div>
                      <div class="md:hidden mt-12 text-center">
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="w-auto px-4">
                      <div class="max-w-2xl xl:max-w-3xl mx-auto text-center">
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <h1 class="mb-10 text-(--b-heading)">{{ $data['extra_text_2'] }}</h1>
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <p class="max-w-md mx-auto mb-10">{{ $data['extra_text_3'] }}</p>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <div class="pb-card group relative inline-block h-16 w-full sm:w-52 bg-(--b-heading) text-(--b-background)">
                          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20">
                              <span class="uppercase">{{ $data['extra_text_4'] }}</span>
                            </div>
                          </div>
                        </div>
                        @endif
                      </div>
                      <div class="md:hidden mt-12 text-center">
                      </div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="w-auto px-4">
                      <div class="max-w-2xl xl:max-w-3xl mx-auto text-center">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h1 class="mb-10 text-(--b-heading)">{{ $data['extra_text_5'] }}</h1>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="max-w-md mx-auto mb-10">{{ $data['extra_text_6'] }}</p>
                        @endif
                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                        <div class="pb-card group relative inline-block h-16 w-full sm:w-52 bg-(--b-heading) text-(--b-background)">
                          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                            <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20">
                              <span class="uppercase">{{ $data['extra_text_7'] }}</span>
                            </div>
                          </div>
                        </div>
                        @endif
                      </div>
                      <div class="md:hidden mt-12 text-center">
                        <span class="inline-block p-1">
                          <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937445 8L7.99906 16Z" fill="currentColor"></path>
                          </svg>
                        </span>
                        <span class="inline-block p-1">
                          <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
                          </svg>
                        </span>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hidden md:block w-auto px-4 text-right">
          <span class="inline-block p-1">
            <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
      </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
