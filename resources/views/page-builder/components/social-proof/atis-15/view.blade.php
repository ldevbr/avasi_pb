<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="mb-16 lg:mb-0 w-full md:w-1/3 lg:w-1/6 px-2">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto h-6', 'placeholderClass' => 'mx-auto h-6 h-8 w-28'])
      </div>
      @endforeach
      </div>
  </div>
</div>
