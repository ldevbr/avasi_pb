<div class="overflow-x-clip">
  <div class="pb-container">
    <h3 class="pb-title mb-8 text-center text-(--b-accent)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap items-center -m-4 lg:-mx-0">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 py-4 lg:px-0">
        <div class="w-80 md:w-auto py-14 mx-auto bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
