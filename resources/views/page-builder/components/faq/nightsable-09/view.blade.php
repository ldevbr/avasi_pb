<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 md:max-w-2xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap -m-1.5">
        @foreach ($data['questions'] as $item)
        <div class="w-full p-1.5">
          <span class="block px-12 py-8 bg-gradient-radial-dark rounded-4xl">
            <div class="flex flex-wrap -m-2">
              <div class="flex-1 p-2">
                <h3 class="text-2xl text-(--b-heading) tracking-2xl">{{ $item['question'] }}</h3>
                <div class="overflow-hidden h-0 duration-500">
                  <p class="text-lg text-(--b-text) mt-3">{{ $item['answer'] }}</p>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="relative top-1.5">
                  <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                <div class="hidden relative top-1.5 transform rotate-180">
                  <svg width="21" height="21" viewbox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.56969 7.79634L9.27469 13.5013C9.94844 14.1751 11.0509 14.1751 11.7247 13.5013L17.4297 7.79634" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
          </span>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
