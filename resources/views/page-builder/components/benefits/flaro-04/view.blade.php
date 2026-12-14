<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap items-center -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="md:max-w-sm">
          <div class="flex flex-wrap items-center -m-3">
            <div class="w-auto p-3">
              <div class="flex items-center justify-center w-20 h-20 bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              </div>
            </div>
            <div class="flex-1 p-3">
              <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
