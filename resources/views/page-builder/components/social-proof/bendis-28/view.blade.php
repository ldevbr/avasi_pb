<div class="overflow-x-clip">
  <div class="pb-container">
    <h3 class="pb-title mb-8 text-center text-(--b-accent)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap items-center -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 p-4">
        <div class="py-16 bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
