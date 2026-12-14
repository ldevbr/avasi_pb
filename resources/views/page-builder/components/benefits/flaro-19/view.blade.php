<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-20 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-16 md:-m-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-16 md:p-3">
        <div class="pb-card px-10 pt-11 text-center bg-(--b-surface) h-96">
          <h3 class="pb-heading mb-3 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto h-72 shadow-2xl transform hover:translate-y-3 transition ease-in-out duration-1000 pb-media w-full'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
