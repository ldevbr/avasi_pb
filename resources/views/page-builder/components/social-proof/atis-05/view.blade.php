<div class="overflow-x-clip">
  <div class="pb-container text-center">
    <h3 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['logos'] as $item)
      <div class="mb-4 w-full md:w-1/2 lg:w-1/4 px-2">
        <div class="pb-card py-16 bg-(--b-surface)">
          <span>
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
          </span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
