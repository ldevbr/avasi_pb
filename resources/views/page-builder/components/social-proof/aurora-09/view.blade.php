<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-10">
        <div class="flex items-center justify-center lg:w-40 h-full px-5 py-3 bg-(--b-background)/10 rounded-xl">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
