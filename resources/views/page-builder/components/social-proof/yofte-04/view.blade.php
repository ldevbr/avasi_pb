<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap justify-between -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto h-8', 'placeholderClass' => 'mx-auto h-8 w-28'])
      </div>
      @endforeach
      </div>
  </div>
</div>
