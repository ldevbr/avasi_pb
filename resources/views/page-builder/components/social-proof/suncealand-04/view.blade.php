<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title text-center mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap items-center justify-center -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-8">
        <div class="pb-card flex items-center h-30 bg-(--b-background)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
