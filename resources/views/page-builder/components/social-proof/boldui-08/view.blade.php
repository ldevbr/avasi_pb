<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <div class="relative h-64 w-full flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6', 'placeholderClass' => 'h-6 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
