<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="text-center text-4xl lg:text-5xl font-bold font-heading mb-24 text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['images'] as $item)
      <div class="w-full sm:w-auto p-4">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endforeach
      </div>
    @endif
    @if ($elements['images_2'] && filled($data['images_2']))
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach ($data['images_2'] as $item)
      <div class="w-full sm:w-auto p-4">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
