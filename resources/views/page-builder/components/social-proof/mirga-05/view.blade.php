<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-center -m-2 mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/6 p-2">
        <div class="pb-card bg-(--b-background) py-10 px-8 h-28 flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-9 w-32'])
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
