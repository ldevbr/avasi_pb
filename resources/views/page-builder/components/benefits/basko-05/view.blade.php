<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-24 text-(--b-heading) text-center">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap items-end -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-10 mx-auto transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
          <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="text-(--b-text) max-w-xs mx-auto">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
