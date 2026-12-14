<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['logos'] as $item)
      <div class="mb-16 lg:mb-0 w-full md:w-1/2 lg:w-1/4 px-2">
        <span>
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
        </span>
      </div>
      @endforeach
      </div>
  </div>
</div>
