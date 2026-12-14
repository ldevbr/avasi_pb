<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="mb-16 lg:mb-0 w-full md:w-1/3 lg:w-1/6 px-2">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-6 w-32'])
      </div>
      @endforeach
      </div>
  </div>
</div>
