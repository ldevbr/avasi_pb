<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-lg w-full object-cover', 'placeholderClass' => 'rounded-lg w-full object-cover aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:max-w-sm lg:ml-auto">
          <h2 class="mb-12 text-4xl md:text-5xl mt-3 font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @foreach ($data['benefits'] as $item)
          <div class="flex mb-6">
            <div class="mr-5 text-(--b-text)">
              <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="max-w-sm">
              <h3 class="mb-2 -mt-1 text-2xl font-bold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text) leading-loose">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
