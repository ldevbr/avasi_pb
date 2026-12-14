<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <h2 class="pb-title text-center mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="pb-card flex flex-wrap bg-(--b-background) border-3 border-(--b-accent) shadow-md">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 lg:w-1/3 xl:w-1/6 border-b-3 border-(--b-accent) xl:border-0">
        <div class="flex items-center justify-center h-44 p-6 xl:border-r-3 border-(--b-accent)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-8 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
