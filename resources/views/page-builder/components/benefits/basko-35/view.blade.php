<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-24 max-w-xl">
      <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-8">
        <div class="md:max-w-xs">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mb-6 w-full aspect-[4/3] max-h-[40rem]'])
          <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
          <p>{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
