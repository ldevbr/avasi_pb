<div class="relative overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'absolute top-0 right-0 w-1/2 h-full w-full aspect-[4/3] max-h-[40rem]'])
  @endif
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['image_2'])
      <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
        <div class="relative">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'block w-full relative aspect-[4/3] max-h-[40rem]'])
        </div>
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-md mx-auto">
          <h2 class="pb-title mb-9 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading) mb-14">{{ $data['subtitle'] }}</p>
          @endif
          <div>
            @foreach ($data['benefits'] as $item)
            <div class="flex items-center mb-8">
              <p class="pb-heading text-(--b-heading)">{{ $item['title'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
