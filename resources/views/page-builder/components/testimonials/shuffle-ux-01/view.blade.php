<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-5/12 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto pb-media w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="w-full lg:w-7/12 px-4">
        <div class="max-w-xl lg:ml-auto">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'mb-4 w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
          @foreach ($data['testimonials'] as $item)
          <p class="pb-quote mb-9 text-(--b-text)">{{ $item['quote'] }}</p>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
