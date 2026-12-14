<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-px">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 mb-8 lg:mb-0 px-px">
        <div class="w-80 md:w-auto py-14 mx-auto bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
