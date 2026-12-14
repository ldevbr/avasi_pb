<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="pb-card h-full max-w-md mx-auto py-12 px-8 bg-(--b-background) border-3 border-(--b-accent) shadow-md text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mx-auto mb-4 w-full aspect-[4/3] max-h-[40rem]'])
          <h4 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h4>
          <p>{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
