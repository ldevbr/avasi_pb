<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="relative w-full">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
          @endif
          <div class="text-center absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2">
            @if ($elements['badge'] && filled($data['badge']))
            <p class="text-sm text-(--b-accent) font-bold mb-2">{{ $data['badge'] }}</p>
            @endif
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
        </div>
      </div>
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8 lg:mb-0">
        <div class="relative w-full">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
