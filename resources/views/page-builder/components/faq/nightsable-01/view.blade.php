<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 md:max-w-2xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap p-3 md:-m-8">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 p-3 md:p-8">
        <div class="flex flex-wrap -m-3">
          <div class="w-full p-3">
            <span class="block py-7 border-b border-(--b-text)/20">
              <div class="flex flex-wrap -m-2">
                <div class="flex-1 p-2">
                  <h3 class="text-2xl text-(--b-heading) tracking-2xl">{{ $item['question'] }}</h3>
                  <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['answer'] }}</p>
                  </div>
                </div>
                <div class="w-auto p-2">
                  <div>
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div class="hidden transform rotate-180">
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </span>
          </div>
          <div class="w-full p-3">
            <span class="block py-7 border-b border-(--b-text)/20">
              <div class="flex flex-wrap -m-2">
                <div class="flex-1 p-2">
                  <h3 class="text-2xl text-(--b-heading) tracking-2xl">{{ $item['extra_text'] }}</h3>
                  <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['extra_text_2'] }}</p>
                  </div>
                </div>
                <div class="w-auto p-2">
                  <div>
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div class="hidden transform rotate-180">
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </span>
          </div>
          <div class="w-full p-3">
            <span class="block py-7 border-b border-(--b-text)/20">
              <div class="flex flex-wrap -m-2">
                <div class="flex-1 p-2">
                  <h3 class="text-2xl text-(--b-heading) tracking-2xl">{{ $item['extra_text_3'] }}</h3>
                  <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['extra_text_4'] }}</p>
                  </div>
                </div>
                <div class="w-auto p-2">
                  <div>
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div class="hidden transform rotate-180">
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </span>
          </div>
          <div class="w-full p-3">
            <span class="block py-7 border-b border-(--b-text)/20">
              <div class="flex flex-wrap -m-2">
                <div class="flex-1 p-2">
                  <h3 class="text-2xl text-(--b-heading) tracking-2xl">{{ $item['extra_text_5'] }}</h3>
                  <div class="overflow-hidden h-0 duration-500">
                    <p class="text-lg text-(--b-text) mt-3">{{ $item['extra_text_6'] }}</p>
                  </div>
                </div>
                <div class="w-auto p-2">
                  <div>
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <div class="hidden transform rotate-180">
                    <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
