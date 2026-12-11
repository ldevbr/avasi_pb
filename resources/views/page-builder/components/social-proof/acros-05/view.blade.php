<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 px-4 mb-8">
        <div class="flex h-32 px-4 items-center justify-center bg-(--b-background) rounded-md">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
