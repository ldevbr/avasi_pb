<div class="overflow-x-clip">
  <div class="pb-container">
    <h3 class="pb-title mb-8 text-center text-(--b-text)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-8 lg:mb-0">
        <div class="pb-card flex items-center h-32 md:h-36 px-4 md:px-8 bg-(--b-surface) shadow-md">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
