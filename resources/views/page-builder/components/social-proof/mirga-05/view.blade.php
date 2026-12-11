<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap justify-center -m-2 mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/6 p-2">
        <div class="bg-(--b-background) rounded-2xl py-10 px-8 h-28 flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-9', 'placeholderClass' => 'h-9 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
    <div class="flex justify-center gap-4">
      <div class="w-auto">
        <span>
          <div class="w-2 h-2 rounded-full bg-(--b-heading) text-(--b-background)"></div>
        </span>
      </div>
      <div class="w-auto">
        <span>
          <div class="w-2 h-2 rounded-full bg-(--b-surface) hover:bg-(--b-heading) transition duration-200"></div>
        </span>
      </div>
    </div>
  </div>
</div>
