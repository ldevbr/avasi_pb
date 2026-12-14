  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mb-8 w-full aspect-[4/3] max-h-[40rem]'])
        <h4 class="pb-heading mb-2 text-(--b-heading)">{{ $item['title'] }}</h4>
        <span class="text-sm">{{ $item['text'] }}</span>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
