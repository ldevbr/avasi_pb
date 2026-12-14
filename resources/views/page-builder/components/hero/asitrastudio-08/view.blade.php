<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative flex flex-wrap -mx-3 mb-32 lg:mb-24">
      @if ($elements['images'] && filled($data['images']))
      @foreach ($data['images'] as $item)
      <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-44 h-44 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'relative w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endforeach
      @endif
      @if ($elements['images_2'] && filled($data['images_2']))
      <div class="w-full lg:w-1/2 px-3">
        <div class="flex -mx-3">
          @foreach ($data['images_2'] as $item)
          <div class="w-5/12 px-3">
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block w-full h-40 md:h-52 lg:h-67 pb-media'])
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
    <div class="pb-container relative text-center">
      <h1 class="pb-display text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
  </div>
</div>
