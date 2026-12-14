<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/5 p-4">
        <div class="pb-card flex w-full h-32 items-center justify-center border-2 border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-16 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
