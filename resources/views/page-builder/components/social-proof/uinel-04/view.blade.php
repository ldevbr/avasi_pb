<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-4 justify-items-center items-center">
        @foreach ($data['logos'] as $item)
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mb-10 lg:mb-0 h-10 w-32'])
        @endforeach
        </div>
    </div>
  </div>
</div>
