<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="rounded-xl">
      <div class="flex flex-wrap">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
