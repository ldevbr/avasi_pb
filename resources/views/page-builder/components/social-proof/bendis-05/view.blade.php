<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-px">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 mb-8 lg:mb-0 px-px">
        <div class="w-80 md:w-auto py-14 mx-auto bg-(--b-heading)/10 clip-path-both">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6 mx-auto', 'placeholderClass' => 'h-6 mx-auto h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
