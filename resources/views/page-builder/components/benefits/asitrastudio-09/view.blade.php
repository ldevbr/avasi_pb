<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto lg:max-w-none">
      <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
          <div class="max-w-xl">
            <span class="group block text-left w-full py-10 px-0 border-b border-(--b-text)/20">
              <div class="flex w-full justify-between items-center">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <h5 class="text-3xl sm:text-4xl text-(--b-heading)">{{ $data['subtitle'] }}</h5>
                @endif
                <span class="inline-block transform">
                    <span class="shrink-0 ml-4">
                        <svg width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </span>
              </div>
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="overflow-hidden h-0 duration-500">
                  <div class="max-w-lg mt-8">
                    <p class="text-xl">{{ $data['extra_text'] }}</p>
                  </div>
              </div>
              @endif
            </span>
            <span class="group block text-left w-full py-10 px-0 border-b border-(--b-text)/20">
                <div class="flex w-full justify-between items-center">
                  @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                  <h5 class="text-3xl sm:text-4xl text-(--b-heading)">{{ $data['extra_text_2'] }}</h5>
                  @endif
                  <span class="inline-block transform">
                      <span class="shrink-0 ml-4">
                          <svg width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <div class="overflow-hidden h-0 duration-500">
                    <div class="max-w-lg mt-8">
                      <p class="text-xl">{{ $data['extra_text_3'] }}</p>
                    </div>
                </div>
                @endif
              </span>
              <span class="group block text-left w-full py-10 px-0 border-b border-(--b-text)/20">
                <div class="flex w-full justify-between items-center">
                  @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                  <h5 class="text-3xl sm:text-4xl text-(--b-heading)">{{ $data['extra_text_4'] }}</h5>
                  @endif
                  <span class="inline-block transform">
                      <span class="shrink-0 ml-4">
                          <svg width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <div class="overflow-hidden h-0 duration-500">
                    <div class="max-w-lg mt-8">
                      <p class="text-xl">{{ $data['extra_text_5'] }}</p>
                    </div>
                </div>
                @endif
              </span>
              <span class="group block text-left w-full py-10 px-0 border-b border-(--b-text)/20">
                <div class="flex w-full justify-between items-center">
                  @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                  <h5 class="text-3xl sm:text-4xl text-(--b-heading)">{{ $data['extra_text_6'] }}</h5>
                  @endif
                  <span class="inline-block transform">
                      <span class="shrink-0 ml-4">
                          <svg width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <div class="overflow-hidden h-0 duration-500">
                    <div class="max-w-lg mt-8">
                      <p class="text-xl">{{ $data['extra_text_7'] }}</p>
                    </div>
                </div>
                @endif
              </span>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto lg:mr-0 w-full', 'placeholderClass' => 'block mx-auto lg:mr-0 w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
