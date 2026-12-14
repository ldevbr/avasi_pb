<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -m-8">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto transform hover:-translate-y-1 transition duration-500 pb-media w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="pb-title mb-24 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['stats'] && filled($data['stats']))
          @foreach ($data['stats'] as $item)
          <div class="mb-8">
            <h3 class="pb-stat mb-3 inline-block text-(--b-heading)">{{ $item['value'] }}</h3>
            <p class="text-(--b-heading)">{{ $item['label'] }}</p>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
