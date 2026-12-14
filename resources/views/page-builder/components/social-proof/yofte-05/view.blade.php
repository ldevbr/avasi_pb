<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-8 text-(--b-text)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -mx-4 justify-between">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-6 lg:mb-0">
        <div class="py-12 px-2 rounded-md shadow-2xl">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-6 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
