<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title text-(--b-accent) mb-20 text-center">{{ $data['title'] }}</h2>
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-4 -mb-18">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 xl:w-1/6 px-4 mb-18">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
