<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="relative w-full">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          <div class="text-center absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="pb-eyebrow text-(--b-accent) mb-2">{{ $data['badge'] }}</p>
            @endif
            <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
      </div>
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="relative w-full">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block w-full h-10'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
