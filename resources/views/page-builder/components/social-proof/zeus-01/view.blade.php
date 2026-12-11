<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-4">
        <div class="bg-(--b-surface) rounded-xl py-12">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
