<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-between -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
      </div>
      @endforeach
      </div>
  </div>
</div>
