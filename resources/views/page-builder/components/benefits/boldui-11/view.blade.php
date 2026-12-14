<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<div class="relative flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <div class="max-w-xs mx-auto md:px-8 text-center">
          <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-10 text-(--b-text) text-justify">{{ $item['text'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full h-80 rounded-b-full'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
