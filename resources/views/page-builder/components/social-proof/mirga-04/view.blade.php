<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="rounded-4xl px-8">
      <h2 class="pb-title mb-20 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap items-center justify-center -m-8 mb-8">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-9 w-32'])
        </div>
        @endforeach
        </div>
      <div class="flex flex-wrap items-center justify-center -m-8 mb-0">
        @foreach ($data['logos_2'] as $item)
        <div class="w-auto p-8">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-9 w-full'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
