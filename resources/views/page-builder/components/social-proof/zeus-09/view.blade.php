<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-10 text-center text-(--b-text)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-4">
        <div class="pb-card bg-(--b-surface) py-12">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-8 mx-auto w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
