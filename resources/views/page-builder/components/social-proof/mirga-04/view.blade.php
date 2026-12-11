<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="rounded-4xl px-8">
      <h6 class="text-5xl font-medium mb-20 text-center font-heading text-(--b-heading)">{{ $data['title'] }}</h6>
      <div class="flex flex-wrap items-center justify-center -m-8 mb-8">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-9', 'placeholderClass' => 'h-9 h-8 w-28'])
        </div>
        @endforeach
        </div>
      <div class="flex flex-wrap items-center justify-center -m-8 mb-0">
        @foreach ($data['logos_2'] as $item)
        <div class="w-auto p-8">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-9', 'placeholderClass' => 'h-9 w-full'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
