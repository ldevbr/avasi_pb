<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:flex-nowrap">
      <div class="flex lg:flex-col w-full lg:w-auto justify-center items-center mb-2 lg:mr-16">
      </div>
      <div class="flex flex-wrap lg:max-w-sm mx-auto">
        @foreach ($data['benefits'] as $item)
        <div class="w-1/2 md:w-1/3 lg:w-full mb-4">
          <div class="pt-10 pb-8 px-6 bg-(--b-background) text-center rounded-sm shadow-sm">
            <svg class="w-10 h-10 mx-auto mb-4 text-(--b-accent)" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
            </svg>
            <h3 class="mb-2 font-bold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-sm text-(--b-text) leading-loose">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      <div class="w-full lg:w-auto">
        <div class="py-6 lg:pl-32">
          <div class="mb-4">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="text-xs py-1 px-3 text-(--b-accent) font-semibold bg-(--b-accent)/10 rounded-xl">{{ $data['badge'] }}</span>
            @endif
            <h2 class="text-4xl mt-3 font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <div class="flex items-start py-4">
            <div class="w-8 mr-5 text-(--b-accent)">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <div>
              <h3 class="mb-2 text-xl font-semibold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text) leading-loose">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
