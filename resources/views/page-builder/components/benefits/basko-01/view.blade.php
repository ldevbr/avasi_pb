<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="max-w-xs mx-auto text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto mb-9 w-full aspect-[4/3] max-h-[40rem]'])
          <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-8">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-link transition duration-200'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
