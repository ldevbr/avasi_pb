<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full lg:w-4/12 px-4 order-last lg:order-first">
        <div>
          @foreach ($data['items'] as $item)
          <div class="pb-card block mb-8 py-6 px-12 text-left hover:bg-(--b-background) hover:shadow-lg transition duration-150 bg-(--b-background) shadow-lg">
            <div class="flex items-center">
              <div>
                <span class="pb-heading block mb-1 text-(--b-heading)">{{ $item['title'] }}</span>
                <span class="text-sm block text-(--b-text)">{{ $item['text'] }}</span>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
      <div class="w-full lg:w-8/12 px-4">
        <div class="max-w-xl lg:max-w-lg xl:max-w-3xl lg:ml-auto pt-8">
            @foreach ($data['testimonials'] as $item)
            <div>
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block mb-8 size-12'])
                <h3 class="pb-heading mb-5 text-(--b-heading)">{{ $item['name'] }}</h3>
                <p class="pb-quote mb-10">{{ $item['quote'] }}</p>
            </div>
            @endforeach
            </div>
      </div>
    </div>
  </div>
</div>
