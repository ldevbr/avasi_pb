<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 pb-12 lg:pb-0">
        <div class="max-w-md">
          <h2 class="mb-8 text-4xl font-bold font-heading text-(--b-accent)">{{ $data['title'] }}</h2>
          @foreach ($data['benefits'] as $item)
          <div class="flex items-start mb-8">
            <div class="mr-4">
              <svg class="text-(--b-accent) h-6 w-6" viewbox="0 0 26 21" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.8075 15.5254L23.3675 0.965393L26 3.59789L8.8075 20.8229L0 12.0479L2.665 9.38289L8.8075 15.5254Z"></path>
              </svg>
            </div>
            <div>
              <h3 class="mb-2 text-lg font-semibold font-heading text-(--b-accent)">{{ $item['title'] }}</h3>
              <p class="text-base text-(--b-text) leading-loose">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full -112 object-cover lg:clip-path-left-top', 'placeholderClass' => 'w-full -112 object-cover lg:clip-path-left-top aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
