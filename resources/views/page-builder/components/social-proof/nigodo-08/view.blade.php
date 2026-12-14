<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <h2 class="pb-title text-center mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="pb-card flex items-center justify-center h-44 p-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
