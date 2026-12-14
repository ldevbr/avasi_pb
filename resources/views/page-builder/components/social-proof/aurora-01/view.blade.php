<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center mb-10">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/4 px-4 mb-10">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto md:mx-0 h-10 w-32'])
      </div>
      @endforeach
      </div>
  </div>
</div>
