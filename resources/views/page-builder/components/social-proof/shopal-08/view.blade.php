<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-4 -mb-8">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 xl:w-1/6 px-4 mb-8">
          <div class="pb-card flex items-center justify-center px-6 h-36 border-2 border-(--b-text)/20 shadow-sm">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
