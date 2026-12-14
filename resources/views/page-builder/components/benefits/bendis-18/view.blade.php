<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-4 -mb-6">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full h-64 lg:h-72'])
        <div class="py-16 px-10 text-center bg-(--b-background)">
          <h3 class="pb-heading mb-4 text-(--b-accent) uppercase">{{ $item['title'] }}</h3>
          <p class="text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
