<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 px-2 mb-4 lg:mb-0">
        <div class="flex items-center justify-center h-28 px-4 border border-(--b-text)/20 rounded-4xl">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-10', 'placeholderClass' => 'h-10 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
