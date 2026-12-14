<div class="overflow-x-clip relative">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
        <div class="max-w-md lg:mx-auto">
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        @foreach ($data['benefits'] as $item)
        <div class="flex items-center max-w-md mb-10">@include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'block mr-4 w-full aspect-[4/3] max-h-[40rem]'])
          <p class="pb-heading">{{ $item['title'] }}</p>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
