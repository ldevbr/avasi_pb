<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
            <div class="flex flex-wrap -m-10">
            @foreach ($data['benefits'] as $item)
            <div class="w-auto p-10">
              <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
