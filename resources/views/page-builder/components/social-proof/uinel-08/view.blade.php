<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/3 lg:w-1/6 px-2 mb-4 lg:mb-0">
        <div class="pb-card flex items-center justify-center h-28 px-4 border border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
