<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center mb-12">
      <div class="w-full lg:w-1/2 mb-6 lg:mb-0">
        <h2 class="text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/2">
        <p class="lg:pl-16 text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap -mx-3 -mb-6">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="pt-8 px-6 pb-6 bg-(--b-background) text-center rounded-sm shadow-sm">
          <svg class="w-10 h-10 mx-auto mb-4 text-(--b-accent)" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
          </svg>
          <h3 class="mb-2 font-bold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="text-sm text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
