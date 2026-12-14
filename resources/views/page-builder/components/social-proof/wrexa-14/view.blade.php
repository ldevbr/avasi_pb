<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-center -mx-4 -mb-16">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 xl:w-1/6 px-4 mb-16">
        <div class="flex items-center justify-center h-20 p-4 bg-(--b-background)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
