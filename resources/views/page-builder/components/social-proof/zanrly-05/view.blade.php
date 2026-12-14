<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
  </div>
  <div class="flex flex-nowrap items-center -m-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
    @foreach ($data['logos'] as $item)
    <div class="shrink-0 w-64 p-4 snap-start">
      <div class="pb-card py-24 px-8 h-full bg-(--b-background)">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
      </div>
    </div>
    @endforeach
    </div>
  <div class="flex flex-nowrap items-center -m-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
    @foreach ($data['logos_2'] as $item)
    <div class="shrink-0 w-64 p-4 snap-start">
      <div class="pb-card py-24 px-8 h-full bg-(--b-background)">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      </div>
    </div>
    @endforeach
    </div>
</div>
