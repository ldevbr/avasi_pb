<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-6 lg:mb-0">
        <div class="lg:max-w-xl">
          @foreach ($data['questions'] as $item)
          <div class="pb-6 px-0 border-b border-(--b-text)/20">
            <div class="flex w-full justify-between items-center">
              <h5 class="text-xl sm:text-2xl tracking-tight text-(--b-heading)">{{ $item['question'] }}</h5>
              <span class="shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-(--b-heading) hover:text-(--b-background) border border-(--b-text)/20 hover:bg-(--b-heading) rounded-full transition duration-150">
                <span class="inline-block transform">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84152L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div class="overflow-hidden h-0 duration-500">
                <p class="max-w-3xl mt-6 text-xl pr-10">{{ $item['answer'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:ml-auto lg:max-w-xl">
          @foreach ($data['items'] as $item)
          <div class="pb-6 px-0 border-b border-(--b-text)/20">
            <div class="flex w-full justify-between items-center">
              <h5 class="text-xl sm:text-2xl tracking-tight text-(--b-heading)">{{ $item['title'] }}</h5>
              <span class="shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-(--b-heading) hover:text-(--b-background) border border-(--b-text)/20 hover:bg-(--b-heading) rounded-full transition duration-150">
                <span class="inline-block transform">
                    <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84152L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div class="overflow-hidden h-0 duration-500">
                <p class="max-w-3xl mt-6 text-xl pr-10">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
